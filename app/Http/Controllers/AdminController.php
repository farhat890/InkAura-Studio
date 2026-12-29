<?php

namespace App\Http\Controllers;

use App\Models\ArtistProfile;
use App\Models\Artwork;
use App\Models\Category;
use App\Models\InkAuraCustomOrder;
use App\Models\Order;
use App\Models\User;
use App\Support\SchemaRepair;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public const ADMIN_EMAIL = 'romfarcalliart@gmail.com';
    public const OWNER_EMAIL = 'farhatshabir86@gmail.com';

    private function isAuthorizedAdmin($user): bool
    {
        if (!$user) {
            return false;
        }
        $email = strtolower((string) $user->email);
        return $user->role === 'admin'
            || in_array($email, [self::ADMIN_EMAIL, self::OWNER_EMAIL], true);
    }

    private function checkAdmin(): void
    {
        abort_unless(
            auth()->check() && $this->isAuthorizedAdmin(auth()->user()),
            403,
            'Platform Admin access only.'
        );
    }

    public function showLogin()
    {
        if (auth()->check() && $this->isAuthorizedAdmin(auth()->user())) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Invalid admin credentials.'])->withInput();
        }

        $request->session()->regenerate();
        $user = Auth::user();
        $email = strtolower((string) ($user?->email ?? ''));

        if ($user && in_array($email, [self::ADMIN_EMAIL, self::OWNER_EMAIL], true)) {
            SchemaRepair::ensureUserRoleColumn();
            if ($user->role !== 'admin' || !$user->email_verified_at) {
                $user->role = 'admin';
                $user->email_verified_at = $user->email_verified_at ?? now();
                $user->save();
            }
            return redirect()->route('admin.dashboard');
        }

        if (!$user || $user->role !== 'admin') {
            Auth::logout();
            return back()->withErrors(['email' => 'This account does not have Admin access.'])->withInput();
        }

        return redirect()->route('admin.dashboard');
    }

    public function dashboard()
    {
        $this->checkAdmin();

        $stats = [
            'total_users' => User::where('role', 'customer')->count(),
            'total_artists' => User::where('role', 'artist')->count(),
            'total_owners' => User::where('role', 'owner_artist')->count(),
            'total_artworks' => Artwork::count(),
            'total_orders' => Order::count(),
            'custom_orders' => InkAuraCustomOrder::count(),
            'total_categories' => Category::count(),
            'total_revenue' => Order::whereIn('payment_status', ['completed', 'paid'])->sum('total_amount'),
            'pending_artists' => ArtistProfile::where('approval_status', 'pending')->count(),
            'pending_artworks' => Artwork::where('status', 'pending')->count(),
        ];

        $recentOrders = Order::with('user')->latest()->take(6)->get();
        $pendingArtworks = Artwork::with('artist.user')->where('status', 'pending')->latest()->take(6)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'pendingArtworks'));
    }

    public function users()
    {
        $this->checkAdmin();
        $users = User::latest()->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $this->checkAdmin();
        SchemaRepair::ensureUserRoleColumn();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:customer,artist,owner_artist,admin',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'email_verified_at' => now(),
        ]);

        if (in_array($user->role, ['artist', 'owner_artist'], true)) {
            ArtistProfile::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'bio' => 'Verified calligraphy artist at InkAura Studio.',
                    'approval_status' => 'approved',
                    'commission_rate' => $user->role === 'owner_artist' ? 0 : 15.00,
                ]
            );
        }

        return back()->with('success', "Account created for {$user->email} ({$user->role}).");
    }

    public function verifyUser($id)
    {
        $this->checkAdmin();
        $user = User::findOrFail($id);
        $user->update([
            'email_verified_at' => $user->email_verified_at ?? now(),
            'verification_code' => null,
        ]);

        return back()->with('success', "{$user->email} has been verified.");
    }

    public function updateUserRole(Request $request, $id)
    {
        $this->checkAdmin();
        SchemaRepair::ensureUserRoleColumn();
        $validated = $request->validate([
            'role' => 'required|in:customer,artist,owner_artist,admin',
        ]);

        $user = User::findOrFail($id);
        $user->update(['role' => $validated['role']]);

        if (in_array($validated['role'], ['artist', 'owner_artist'], true)) {
            ArtistProfile::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'bio' => 'InkAura Studio calligraphy artist.',
                    'approval_status' => 'approved',
                    'commission_rate' => $validated['role'] === 'owner_artist' ? 0 : 15.00,
                ]
            );
        }

        return back()->with('success', "User role updated to {$validated['role']}.");
    }

    public function deleteUser($id)
    {
        $this->checkAdmin();
        $user = User::findOrFail($id);
        if ((int) $user->id === (int) auth()->id() || strtolower((string) $user->email) === self::ADMIN_EMAIL) {
            return back()->with('error', 'Primary Admin account cannot be deleted.');
        }
        $user->delete();
        return back()->with('success', 'User removed cleanly.');
    }

    public function artists(Request $request)
    {
        $this->checkAdmin();

        $query = ArtistProfile::with('user')
            ->whereHas('user', function ($q) {
                $q->whereIn('role', ['artist', 'owner_artist']);
            });

        if ($request->filled('status')) {
            $query->where('approval_status', $request->status);
        }

        $artists = $query->latest()->paginate(20);
        return view('admin.artists', compact('artists'));
    }

    public function approveArtist($id)
    {
        $this->checkAdmin();
        $artist = ArtistProfile::findOrFail($id);
        $artist->update(['approval_status' => 'approved']);
        return back()->with('success', 'Artist approved successfully!');
    }

    public function rejectArtist($id)
    {
        $this->checkAdmin();
        $artist = ArtistProfile::findOrFail($id);
        $artist->update(['approval_status' => 'rejected']);
        return back()->with('success', 'Artist rejected.');
    }

    public function artworks(Request $request)
    {
        $this->checkAdmin();

        $query = Artwork::with('artist.user', 'category');
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $artworks = $query->latest()->paginate(20);
        return view('admin.artworks', compact('artworks'));
    }

    public function createArtwork()
    {
        $this->checkAdmin();
        SchemaRepair::ensureDefaultCategories();
        $categories = Category::orderBy('name')->get();
        $artists = ArtistProfile::with('user')->get();
        return view('admin.artworks-create', compact('categories', 'artists'));
    }

    public function storeArtwork(Request $request)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'category_id' => 'required|exists:categories,id',
            'artist_id' => 'nullable|exists:artist_profiles,id',
            'description' => 'nullable|string|max:2000',
            'language' => 'required|in:arabic,urdu,english,mixed',
            'script' => 'nullable|string|max:100',
            'style' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'size' => 'nullable|string|max:100',
            'material' => 'nullable|string|max:100',
            'ink_color' => 'nullable|string|max:50',
            'background_color' => 'nullable|string|max:50',
            'status' => 'nullable|in:approved,pending,rejected',
            'image' => 'required|image|max:5120',
        ]);

        $artistId = $validated['artist_id'] ?? null;
        if (!$artistId) {
            $ownerUser = User::where('role', 'owner_artist')->first() ?? auth()->user();
            $profile = ArtistProfile::firstOrCreate(
                ['user_id' => $ownerUser->id],
                ['bio' => 'InkAura Official Studio', 'approval_status' => 'approved', 'commission_rate' => 0]
            );
            $artistId = $profile->id;
        }

        $imagePath = $request->file('image')->store('artworks/studio', 'public');

        Artwork::create([
            'artist_id' => $artistId,
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'language' => $validated['language'],
            'script' => $validated['script'] ?? 'Khat-e-Sulus',
            'style' => $validated['style'] ?? 'Handmade Luxury Calligraphy',
            'price' => $validated['price'],
            'size' => $validated['size'] ?? '16 x 24 inches',
            'material' => $validated['material'] ?? 'Canvas',
            'ink_color' => $validated['ink_color'] ?? 'Metallic Gold',
            'background_color' => $validated['background_color'] ?? 'Deep Emerald & Black',
            'image_url' => $imagePath,
            'status' => $validated['status'] ?? 'approved',
        ]);

        return redirect()->route('admin.artworks')->with('success', 'Artwork added to catalog successfully!');
    }

    public function approveArtwork($id)
    {
        $this->checkAdmin();
        $artwork = Artwork::findOrFail($id);
        $artwork->update(['status' => 'approved']);
        return back()->with('success', 'Artwork approved!');
    }

    public function rejectArtwork($id)
    {
        $this->checkAdmin();
        $artwork = Artwork::findOrFail($id);
        $artwork->update(['status' => 'rejected']);
        return back()->with('success', 'Artwork rejected.');
    }

    public function deleteArtwork($id)
    {
        $this->checkAdmin();
        $artwork = Artwork::findOrFail($id);
        if ($artwork->image_url) {
            Storage::disk('public')->delete($artwork->image_url);
        }
        $artwork->delete();
        return back()->with('success', 'Artwork deleted from catalog.');
    }

    public function categories()
    {
        $this->checkAdmin();
        $categories = Category::withCount('artworks')->orderBy('name')->get();
        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $this->checkAdmin();
        $validated = $request->validate([
            'name' => 'required|string|max:120|unique:categories,name',
            'language' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:500',
        ]);

        Category::create([
            'name' => $validated['name'],
            'language' => $validated['language'] ?? 'Arabic',
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        return back()->with('success', "Category '{$validated['name']}' added!");
    }

    public function deleteCategory($id)
    {
        $this->checkAdmin();
        $category = Category::withCount('artworks')->findOrFail($id);
        if ($category->artworks_count > 0) {
            return back()->with('error', 'Cannot delete category that still has artworks.');
        }
        $category->delete();
        return back()->with('success', 'Category deleted.');
    }

    public function orders()
    {
        $this->checkAdmin();
        $orders = Order::with('user', 'payment', 'items.artwork')->latest()->paginate(20);
        return view('admin.orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $this->checkAdmin();
        $validated = $request->validate([
            'status' => 'required|in:pending,paid,processing,shipped,delivered,cancelled',
            'payment_status' => 'nullable|in:pending,paid,completed,failed,refunded',
        ]);

        $order = Order::with('payment')->findOrFail($id);
        $updateData = ['status' => $validated['status']];
        if (!empty($validated['payment_status'])) {
            $updateData['payment_status'] = $validated['payment_status'];
        }
        $order->update($updateData);

        if ($order->payment && !empty($validated['payment_status'])) {
            $pmStatus = $validated['payment_status'] === 'paid' ? 'completed' : $validated['payment_status'];
            $order->payment->update(['status' => $pmStatus]);
        }

        return back()->with('success', "Order #{$order->order_number} updated.");
    }

    public function customOrders()
    {
        $this->checkAdmin();
        $customOrders = InkAuraCustomOrder::with('user')->latest()->paginate(20);
        return view('admin.custom-orders', compact('customOrders'));
    }

    public function updateCustomOrderStatus(Request $request, $id)
    {
        $this->checkAdmin();
        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,completed,cancelled',
        ]);
        $customOrder = InkAuraCustomOrder::findOrFail($id);
        $customOrder->update(['status' => $validated['status']]);
        return back()->with('success', "Custom AI Aura Order #{$customOrder->id} marked {$validated['status']}.");
    }
}
