# InkAura_Studio - Complete Platform Specification

## Project Overview
**Name:** InkAura_Studio  
**Stack:** LAPM (Laravel + Apache + PHP + MongoDB)  
**Target:** Web (PWA) + Mobile App (React Native wrapper)  
**Architecture:** Modular monolith with microservice-ready boundaries  
**Timeline:** Phased over 6-12 months  

---

## 1. User Roles & Portals

### 1.1 Super Admin Portal (`/admin`)
- Platform analytics & revenue dashboard
- User management (all roles)
- Content moderation (artworks, reviews, disputes)
- Commission/fee configuration
- System health monitoring
- AI Aura usage analytics & cost tracking
- Promotional banner management

### 1.2 Artist Portal (`/artist`) - Two Types:
#### A. Owner/Primary Artist (You)
- Exclusive calligraphy collection management
- AI Aura training data upload (your handwriting samples)
- Custom order fulfillment workflow
- Physical shipping management
- Revenue analytics (personal + platform commission)
- AI Aura model retraining triggers

#### B. Registered Artists (Third-party)
- Portfolio management
- Artwork listing (digital + physical)
- Order management
- Commission earnings tracking
- AI Aura access (platform-trained models)
- Verification badge system

### 1.3 Customer/Buyer Portal (`/`)
- Browse & search artworks
- AI Aura custom calligraphy generator
- AR Wall Preview (WebXR)
- Cart & checkout
- Order tracking
- Wishlist & collections
- Review & rating system

---

## 2. Core Features by Phase

### Phase 1: Foundation (Weeks 1-6)
- [ ] Laravel 11 + MongoDB setup with proper indexes
- [ ] Multi-guard authentication (admin, artist, customer)
- [ ] Role-based access control (Spatie Laravel Permission)
- [ ] Artist registration & verification workflow
- [ ] Basic artwork CRUD (image upload, metadata, pricing)
- [ ] Shopping cart + checkout (Stripe/Razorpay integration)
- [ ] Order management system
- [ ] Basic admin dashboard
- [ ] Responsive UI with Tailwind CSS + 3D animations (Three.js/GSAP)
- [ ] PWA configuration (manifest, service worker)

### Phase 2: AI Aura Engine (Weeks 7-14)
- [ ] Handwriting style extraction pipeline
  - Upload 20-50 handwriting samples per artist
  - Feature extraction (stroke width, slant, spacing, pressure simulation)
  - Style embedding generation (vector representation)
- [ ] Text-to-Calligraphy Generation
  - Prompt engineering layer for multilingual (Arabic, Urdu, English)
  - Style transfer using ControlNet + LoRA fine-tuning
  - Background/style customization (paper texture, ink color, effects)
  - Real-time preview with parameter adjustment
- [ ] AI Aura Customer Flow
  - Customer enters text + selects style + customizes
  - Generate 4 variants → customer picks → sends to artist for handmade fulfillment
  - Artist receives order with AI reference + customer notes
  - Pricing: AI preview FREE, physical fulfillment PAID
- [ ] Model versioning & A/B testing
- [ ] GPU queue management (Laravel Horizon + Redis)

### Phase 3: AR Wall Preview (Weeks 15-22)
- [ ] WebXR/AR.js integration
- [ ] Markerless plane detection (floor/wall)
- [ ] Automatic perspective & scale calculation
- [ ] Real-time lighting estimation
- [ ] Artwork placement without user adjustment
- [ ] Camera permission handling (iOS Safari + Android Chrome)
- [ ] Fallback: Static wall mockup generator (server-side)
- [ ] Shareable AR session links

### Phase 4: Advanced Features (Weeks 23-36)
- [ ] 3D Animated Welcome Page (Three.js + GSAP ScrollTrigger)
- [ ] Advanced search (Algolia/Meilisearch)
- [ ] Recommendation engine
- [ ] Artist analytics dashboard
- [ ] Subscription tiers for artists
- [ ] Multi-language support (RTL for Arabic/Urdu)
- [ ] Native mobile app (React Native + Expo)
- [ ] Push notifications
- [ ] Advanced admin analytics (Mixpanel/PostHog)

---

## 3. Database Schema (MongoDB Collections)

### 3.1 Users Collection
```javascript
{
  _id: ObjectId,
  uuid: UUID,                    // Public identifier
  role: Enum['super_admin', 'artist_owner', 'artist', 'customer'],
  email: String (unique, indexed),
  password_hash: String,
  phone: String,
  phone_verified: Boolean,
  email_verified: Boolean,
  status: Enum['pending', 'active', 'suspended', 'banned'],
  
  // Profile
  first_name: String,
  last_name: String,
  display_name: String,
  avatar_url: String,
  bio: String,
  website: String,
  social_links: { instagram, twitter, tiktok, youtube },
  
  // Artist-specific
  artist_profile: {
    verification_status: Enum['unverified', 'pending', 'verified', 'rejected'],
    verification_documents: [String],
    commission_rate: Number (default: 15%),  // Platform takes this %
    bank_details: { account_holder, account_number, iban, bank_name },
    tax_id: String,
    payout_schedule: Enum['weekly', 'biweekly', 'monthly'],
    ai_aura_access: Boolean,
    ai_aura_model_id: ObjectId (ref: ai_models),
    total_sales: Number,
    total_earnings: Number,
    rating: Number,
    review_count: Number
  },
  
  // Customer-specific
  customer_profile: {
    shipping_addresses: [{
      label: String,
      full_name: String,
      phone: String,
      address_line1: String,
      address_line2: String,
      city: String,
      state: String,
      postal_code: String,
      country: String,
      is_default: Boolean
    }],
    payment_methods: [{
      type: Enum['card', 'bank_transfer', 'wallet'],
      token: String,  // Stripe payment method ID
      last4: String,
      brand: String,
      is_default: Boolean
    }],
    wishlist: [ObjectId],  // ref: artworks
    ai_aura_generations: Number,
    total_orders: Number,
    total_spent: Number
  },
  
  // Admin-specific
  admin_profile: {
    permissions: [String],
    department: String
  },
  
  created_at: DateTime,
  updated_at: DateTime,
  last_login_at: DateTime,
  deleted_at: DateTime (soft delete)
}
```

### 3.2 Artworks Collection
```javascript
{
  _id: ObjectId,
  uuid: UUID,
  artist_id: ObjectId (ref: users),
  artist_uuid: String (denormalized),
  
  // Basic Info
  title: String,
  description: String,
  language: Enum['arabic', 'urdu', 'english', 'mixed'],
  calligraphy_style: Enum['nastaliq', 'diwani', 'thuluth', 'kufi', 'ruqaa', 'modern', 'custom'],
  
  // Media
  images: [{
    url: String,
    alt: String,
    is_primary: Boolean,
    order: Number,
    type: Enum['main', 'detail', 'process', 'framed', 'ar_preview']
  }],
  video_url: String,
  model_3d_url: String,  // .glb for 3D viewer
  
  // Pricing & Inventory
  pricing: {
    type: Enum['fixed', 'auction', 'custom_order'],
    base_price: Number (in smallest currency unit),
    currency: String (default: 'PKR'),
    custom_order_min: Number,
    custom_order_max: Number
  },
  inventory: {
    track_quantity: Boolean,
    quantity: Number,
    is_unlimited: Boolean,
    is_digital: Boolean,
    digital_file_url: String
  },
  
  // Physical Specs
  physical_specs: {
    dimensions: { width_cm: Number, height_cm: Number, depth_cm: Number },
    weight_grams: Number,
    paper_type: String,
    ink_type: String,
    framing: Enum['none', 'framed', 'canvas', 'acrylic'],
    framing_options: [{
      frame_style: String,
      frame_color: String,
      price_adjustment: Number
    }]
  },
  
  // AI Aura
  ai_aura: {
    is_ai_generated: Boolean,
    base_style_id: ObjectId (ref: ai_styles),
    generation_params: {
      text: String,
      style_strength: Number,
      color_palette: [String],
      background: String,
      effects: [String]
    },
    parent_artwork_id: ObjectId (if variation)
  },
  
  // AR Preview
  ar_preview: {
    enabled: Boolean,
    marker_url: String,
    scale_factor: Number,
    wall_presets: [{
      room_type: Enum['living', 'bedroom', 'office', 'hallway'],
      wall_color: String,
      lighting: String,
      preview_image_url: String
    }]
  },
  
  // SEO & Discovery
  tags: [String],
  categories: [ObjectId],  // ref: categories
  seo_slug: String (unique, indexed),
  meta_title: String,
  meta_description: String,
  
  // Status
  status: Enum['draft', 'pending_review', 'active', 'sold', 'archived', 'rejected'],
  featured: Boolean,
  featured_until: DateTime,
  view_count: Number,
  favorite_count: Number,
  share_count: Number,
  
  // Timestamps
  published_at: DateTime,
  created_at: DateTime,
  updated_at: DateTime,
  deleted_at: DateTime
}
```

### 3.3 Categories Collection
```javascript
{
  _id: ObjectId,
  name: { en: String, ar: String, ur: String },
  slug: String (unique),
  description: { en: String, ar: String, ur: String },
  parent_id: ObjectId (nullable, for subcategories),
  image_url: String,
  sort_order: Number,
  is_active: Boolean,
  artwork_count: Number (denormalized)
}
```

### 3.4 Orders Collection
```javascript
{
  _id: ObjectId,
  order_number: String (unique, human-readable: INK-2026-001234),
  uuid: UUID,
  
  customer_id: ObjectId (ref: users),
  customer_snapshot: { name, email, phone, shipping_address },
  
  items: [{
    artwork_id: ObjectId,
    artwork_snapshot: { title, images, pricing, physical_specs },
    artist_id: ObjectId,
    quantity: Number,
    unit_price: Number,
    total_price: Number,
    customization: {
      is_custom: Boolean,
      ai_aura_generation_id: ObjectId,
      customer_notes: String,
      artist_notes: String,
      approved_design_url: String
    }
  }],
  
  pricing: {
    subtotal: Number,
    platform_fee: Number,
    shipping_fee: Number,
    tax: Number,
    discount: Number,
    total: Number,
    currency: String
  },
  
  shipping: {
    carrier: String,
    tracking_number: String,
    tracking_url: String,
    status: Enum['pending', 'processing', 'shipped', 'delivered', 'returned'],
    shipped_at: DateTime,
    delivered_at: DateTime,
    address: Object (full address)
  },
  
  payment: {
    method: Enum['stripe', 'razorpay', 'bank_transfer', 'cod', 'wallet'],
    transaction_id: String,
    status: Enum['pending', 'paid', 'failed', 'refunded', 'partially_refunded'],
    paid_at: DateTime,
    refunded_at: DateTime,
    refund_amount: Number
  },
  
  status: Enum['pending', 'confirmed', 'in_production', 'ready_to_ship', 'shipped', 'delivered', 'completed', 'cancelled', 'disputed'],
  status_history: [{
    status: String,
    note: String,
    changed_by: ObjectId,
    created_at: DateTime
  }],
  
  // AI Aura Custom Order Flow
  ai_aura_workflow: {
    generation_request_id: ObjectId,
    customer_approved_at: DateTime,
    artist_accepted_at: DateTime,
    production_started_at: DateTime,
    production_completed_at: DateTime
  },
  
  created_at: DateTime,
  updated_at: DateTime,
  completed_at: DateTime
}
```

### 3.5 AI Styles/Models Collection
```javascript
{
  _id: ObjectId,
  uuid: UUID,
  artist_id: ObjectId (ref: users),  // null = platform base model
  name: String,
  description: String,
  
  // Training Data
  training_samples: [{
    image_url: String,
    text_content: String,
    language: String,
    quality_score: Number
  }],
  
  // Model Config
  model_type: Enum['lora', 'controlnet', 'stylegan', 'diffusion'],
  base_model: String,  // e.g., 'SDXL', 'Flux', 'custom'
  model_version: String,
  model_weights_url: String,  // S3/R2 path
  config: {
    resolution: [1024, 1024],
    steps: 30,
    cfg_scale: 7,
    sampler: 'euler_a',
    controlnet_conditioning_scale: 1.0
  },
  
  // Style Characteristics (extracted/analyzed)
  style_vector: [Number],  // Embedding for similarity search
  characteristics: {
    stroke_width_avg: Number,
    stroke_width_variance: Number,
    slant_angle: Number,
    letter_spacing: Number,
    line_spacing: Number,
    pressure_simulation: Number,
    flourish_tendency: Number,
    connectivity: Number
  },
  
  // Supported Languages
  supported_languages: [String],  // ['arabic', 'urdu', 'english']
  supported_styles: [String],     // ['nastaliq', 'diwani', ...]
  
  // Performance Metrics
  metrics: {
    generation_count: Number,
    avg_generation_time_ms: Number,
    success_rate: Number,
    user_rating: Number,
    cost_per_generation: Number
  },
  
  status: Enum['training', 'ready', 'deprecated', 'failed'],
  is_public: Boolean,  // Available to all artists
  version: Number,
  parent_model_id: ObjectId,
  
  created_at: DateTime,
  updated_at: DateTime,
  trained_at: DateTime
}
```

### 3.6 AI Generations Collection
```javascript
{
  _id: ObjectId,
  uuid: UUID,
  customer_id: ObjectId (ref: users),
  artist_id: ObjectId (ref: users, nullable),  // Target artist for fulfillment
  style_id: ObjectId (ref: ai_styles),
  
  // Input Parameters
  input: {
    text: String,
    language: Enum['arabic', 'urdu', 'english'],
    style_strength: Number (0-1),
    color_palette: [String],  // Hex colors
    background: String,       // 'paper', 'canvas', 'transparent', 'custom'
    background_image_url: String,
    effects: [String],        // ['glow', 'shadow', 'texture', 'ink_bleed']
    aspect_ratio: String,     // '1:1', '2:3', '3:4', '16:9'
    custom_prompt: String
  },
  
  // Output
  outputs: [{
    image_url: String,
    thumbnail_url: String,
    seed: Number,
    parameters: Object,  // Full generation params for reproducibility
    is_selected: Boolean,
    rank: Number
  }],
  
  // Workflow
  status: Enum['queued', 'processing', 'completed', 'failed', 'expired'],
  selected_output_id: ObjectId,
  customer_feedback: {
    rating: Number (1-5),
    comment: String,
    modifications_requested: String
  },
  
  // Fulfillment
  fulfillment: {
    order_id: ObjectId,
    artist_id: ObjectId,
    status: Enum['pending', 'accepted', 'in_progress', 'completed', 'rejected'],
    artist_notes: String,
    final_artwork_url: String
  },
  
  // Costs
  compute_cost: Number,
  api_cost: Number,
  
  created_at: DateTime,
  completed_at: DateTime,
  expires_at: DateTime (7 days)
}
```

### 3.7 AR Sessions Collection
```javascript
{
  _id: ObjectId,
  uuid: UUID,
  artwork_id: ObjectId (ref: artworks),
  customer_id: ObjectId (ref: users),
  
  session_data: {
    device_type: Enum['mobile', 'tablet', 'desktop'],
    os: String,
    browser: String,
    screen_resolution: String,
    camera_facing: Enum['back', 'front']
  },
  
  tracking: {
    plane_detected: Boolean,
    plane_type: Enum['wall', 'floor', 'table'],
    anchor_position: { x: Number, y: Number, z: Number },
    anchor_rotation: { x: Number, y: Number, z: Number, w: Number },
    scale_factor: Number,
    lighting_estimate: { intensity: Number, color_temp: Number }
  },
  
  interactions: [{
    type: Enum['place', 'rotate', 'scale', 'move', 'capture', 'share'],
    timestamp: DateTime,
    data: Object
  }],
  
  screenshot_url: String,
  share_token: String (for shareable links),
  
  duration_seconds: Number,
  status: Enum['active', 'completed', 'abandoned'],
  
  created_at: DateTime,
  ended_at: DateTime
}
```

### 3.8 Reviews Collection
```javascript
{
  _id: ObjectId,
  order_id: ObjectId (ref: orders),
  artwork_id: ObjectId (ref: artworks),
  customer_id: ObjectId (ref: users),
  artist_id: ObjectId (ref: users),
  
  rating: Number (1-5),
  title: String,
  content: String,
  images: [String],
  
  // Detailed ratings
  detailed_ratings: {
    quality: Number,
    accuracy: Number,
    communication: Number,
    shipping: Number,
    value: Number
  },
  
  is_verified_purchase: Boolean,
  artist_response: {
    content: String,
    responded_at: DateTime
  },
  
  status: Enum['published', 'hidden', 'flagged'],
  helpful_count: Number,
  
  created_at: DateTime,
  updated_at: DateTime
}
```

### 3.9 Notifications Collection
```javascript
{
  _id: ObjectId,
  user_id: ObjectId (ref: users),
  type: Enum['order', 'payment', 'shipping', 'ai_generation', 'review', 'system', 'promotion'],
  title: String,
  message: String,
  data: Object,  // Deep link params
  action_url: String,
  is_read: Boolean,
  read_at: DateTime,
  priority: Enum['low', 'normal', 'high', 'urgent'],
  channels: [Enum['in_app', 'email', 'push', 'sms']],
  sent_channels: [String],
  
  created_at: DateTime
}
```

### 3.10 Settings/Config Collection
```javascript
{
  _id: ObjectId,
  key: String (unique),
  value: Mixed,
  type: Enum['string', 'number', 'boolean', 'json', 'encrypted'],
  category: Enum['general', 'payment', 'shipping', 'ai_aura', 'ar', 'email', 'seo'],
  description: String,
  is_public: Boolean,  // Exposed to frontend
  validation_rules: Object
}
```

---

## 4. API Endpoints

### 4.1 Authentication
```
POST   /api/auth/register              # Customer registration
POST   /api/auth/register/artist       # Artist registration
POST   /api/auth/login                 # Login (email/phone)
POST   /api/auth/logout                # Logout
POST   /api/auth/refresh               # Refresh token
POST   /api/auth/forgot-password       # Request reset
POST   /api/auth/reset-password        # Reset password
POST   /api/auth/verify-email          # Verify email token
POST   /api/auth/verify-phone          # Verify OTP
GET    /api/auth/me                    # Current user
PUT    /api/auth/me                    # Update profile
POST   /api/auth/upload-avatar         # Upload avatar
```

### 4.2 Artist Verification (Admin)
```
GET    /api/admin/artists/pending      # List pending verifications
GET    /api/admin/artists/:id          # View artist details
POST   /api/admin/artists/:id/approve  # Approve artist
POST   /api/admin/artists/:id/reject   # Reject with reason
PUT    /api/admin/artists/:id/commission  # Update commission rate
```

### 4.3 Artworks
```
GET    /api/artworks                   # List (filters, pagination, search)
GET    /api/artworks/featured          # Featured artworks
GET    /api/artworks/:slug             # Single artwork detail
POST   /api/artist/artworks            # Create (artist)
PUT    /api/artist/artworks/:id        # Update (artist owner)
DELETE /api/artist/artworks/:id        # Delete (artist owner)
POST   /api/artist/artworks/:id/images # Upload images
PUT    /api/artist/artworks/:id/status # Update status
GET    /api/artist/artworks            # Artist's artworks
```

### 4.4 Categories
```
GET    /api/categories                 # All categories (tree)
GET    /api/categories/:slug           # Category with artworks
POST   /api/admin/categories           # Create (admin)
PUT    /api/admin/categories/:id       # Update (admin)
DELETE /api/admin/categories/:id       # Delete (admin)
```

### 4.5 Cart & Checkout
```
GET    /api/cart                       # Get cart
POST   /api/cart/items                 # Add to cart
PUT    /api/cart/items/:id             # Update quantity
DELETE /api/cart/items/:id             # Remove from cart
DELETE /api/cart                       # Clear cart
POST   /api/checkout/calculate         # Calculate totals
POST   /api/checkout/create            # Create order + payment intent
GET    /api/checkout/success/:orderId  # Success callback
POST   /api/checkout/webhook           # Payment webhook
```

### 4.6 Orders
```
GET    /api/orders                     # Customer orders
GET    /api/orders/:id                 # Order detail
GET    /api/artist/orders              # Artist orders
PUT    /api/artist/orders/:id/status   # Update order status (artist)
POST   /api/artist/orders/:id/ship     # Mark shipped + tracking
POST   /api/orders/:id/cancel          # Cancel order
POST   /api/orders/:id/refund          # Request refund
GET    /api/admin/orders               # All orders (admin)
```

### 4.7 AI Aura
```
POST   /api/ai-aura/styles             # List available styles
GET    /api/ai-aura/styles/:id         # Style detail
POST   /api/ai-aura/generate           # Generate calligraphy
GET    /api/ai-aura/generations        # Customer's generations
GET    /api/ai-aura/generations/:id    # Generation detail
POST   /api/ai-aura/generations/:id/select  # Select output
POST   /api/ai-aura/generations/:id/fulfill   # Send to artist
GET    /api/artist/ai-aura/requests    # Artist's AI requests
POST   /api/artist/ai-aura/requests/:id/accept # Accept request
POST   /api/artist/ai-aura/requests/:id/complete # Mark complete

# Artist: Train custom model
POST   /api/artist/ai-aura/train       # Upload samples + start training
GET    /api/artist/ai-aura/models      # List artist's models
GET    /api/artist/ai-aura/models/:id  # Model status
POST   /api/artist/ai-aura/models/:id/retrain  # Retrain
```

### 4.8 AR Wall Preview
```
POST   /api/ar/session                 # Create AR session
GET    /api/ar/session/:token          # Get session (shareable)
POST   /api/ar/session/:id/tracking    # Update tracking data
POST   /api/ar/session/:id/screenshot  # Save screenshot
POST   /api/ar/artworks/:id/preview    # Generate static preview images
GET    /api/ar/artworks/:id/presets    # Get wall presets
```

### 4.9 Reviews
```
GET    /api/artworks/:id/reviews       # Artwork reviews
POST   /api/orders/:id/review          # Create review
PUT    /api/reviews/:id                # Update review
POST   /api/artist/reviews/:id/respond # Artist response
GET    /api/artist/reviews             # Artist's reviews
```

### 4.10 Admin Dashboard
```
GET    /api/admin/dashboard/stats      # Overview stats
GET    /api/admin/dashboard/revenue    # Revenue analytics
GET    /api/admin/dashboard/users      # User analytics
GET    /api/admin/dashboard/ai-aura    # AI Aura usage & costs
GET    /api/admin/dashboard/ar         # AR usage analytics
GET    /api/admin/settings             # All settings
PUT    /api/admin/settings/:key        # Update setting
```

---

## 5. AI Aura Technical Architecture

### 5.1 Handwriting Style Extraction Pipeline
```
Input: 20-50 high-res handwriting samples (300 DPI, PNG)
       + Ground truth text for each sample

Process:
1. Preprocessing
   - Deskew, denoise, binarize
   - Line segmentation → Word segmentation → Character segmentation
   
2. Feature Extraction (per character + global)
   - Stroke width transform (SWT)
   - Slant angle (Hough transform)
   - Skeletonization → graph representation
   - Fourier descriptors for stroke shape
   - Texture analysis (ink bleed, paper fiber)
   - Spatial relationships (kerning, line spacing)
   
3. Style Embedding
   - Train StyleGAN/LoRA on artist samples
   - Or: Extract CLIP/VGG features → PCA → 512-dim vector
   - Store as style_vector in ai_styles collection
   
4. Character Mapping
   - Build glyph atlas for Arabic/Urdu/English
   - Map Unicode → stylized glyph variants
   - Ligature handling for Nastaliq
```

### 5.2 Generation Pipeline (GPU Queue)
```
Customer Request → Laravel Queue (Redis) → GPU Worker → Result Storage → Notification

Queue Job: GenerateCalligraphyJob
- Input: generation_id
- Load style model (LoRA weights)
- Build prompt: "{text}, {style_prompt}, {quality_prompt}, {negative_prompt}"
- Run inference (ControlNet + LoRA)
- Generate 4 variants (different seeds)
- Upload to S3/R2
- Update generation record
- Push notification to customer
```

### 5.3 Model Training (Async, Long-running)
```
Training Job: TrainArtistModelJob
- Input: model_id
- Prepare dataset (augment, normalize)
- Fine-tune LoRA on base model (SDXL/Flux)
- Save checkpoints
- Evaluate on validation set
- Generate style_vector
- Update model status → ready
- Notify artist
```

### 5.4 Cost Management
- Track GPU seconds per generation
- Track API calls (if using Replicate/Fal)
- Monthly budget alerts per artist
- Platform covers base model generations
- Custom model training: artist pays or subscription tier

---

## 6. AR Wall Preview Technical Architecture

### 6.1 WebXR Flow (AR.js + Three.js)
```javascript
// Client-side (React component)
1. Request camera permission (getUserMedia)
2. Initialize AR.js with Three.js scene
3. Load artwork as PlaneGeometry with texture
4. Hit-test for plane detection (wall/floor)
5. Auto-place: 
   - Detect wall plane normal
   - Calculate artwork size from physical_specs
   - Position at comfortable viewing distance (1.5-2m)
   - Match lighting (estimate from camera)
6. Render loop: update camera pose, render scene
7. User can: tap to capture screenshot, share link
```

### 6.2 Server-Side Static Preview (Fallback)
```
Input: artwork images + room presets
Process:
1. Use PIL/Sharp + perspective transform
2. Pre-render for 6 room types × 3 wall colors × 3 lighting
3. Store as ar_preview.wall_presets in artwork
4. Customer sees instant preview without camera
```

### 6.3 Camera Calibration
- Detect device model (user agent + screen specs)
- Estimate FOV for proper scale
- iOS: Use ARKit Quick Look fallback for USDZ
- Android: Scene Viewer for GLB

---

## 7. 3D Animated Welcome Page

### 7.1 Animation Sequence (GSAP + Three.js)
```
Scene: Ink particles forming calligraphy strokes
1. Hero Load (0-3s):
   - Dark canvas → ink drops fall
   - Drops form "InkAura" in your handwriting style
   - Particles disperse → reveal UI
   
2. Scroll Animations (GSAP ScrollTrigger):
   - Section 1: Floating 3D calligraphy pieces (parallax)
   - Section 2: AI Aura demo (interactive text input → live preview)
   - Section 3: AR Preview demo (phone mockup with camera feed)
   - Section 4: Artist showcase (horizontal scroll carousel)
   - Section 5: CTA → "Start Creating"
```

### 7.2 Performance
- Three.js InstancedMesh for particles
- LOD for complex geometries
- RequestIdleCallback for non-critical init
- Preload critical assets
- Target: 60fps on 5-year-old phones

---

## 8. Frontend Architecture

### 8.1 Tech Stack
- **Framework:** React 18 + TypeScript + Vite
- **Styling:** Tailwind CSS + CSS Variables (theming)
- **State:** Zustand (global) + TanStack Query (server state)
- **Routing:** React Router v6
- **Forms:** React Hook Form + Zod
- **Animation:** GSAP + Framer Motion
- **3D:** Three.js + React Three Fiber + Drei
- **AR:** AR.js + WebXR polyfill
- **i18n:** i18next (RTL support)
- **PWA:** Workbox + Vite PWA plugin

### 8.2 Project Structure
```
frontend/
├── public/
│   ├── manifest.json
│   ├── sw.js
│   └── models/ (GLB files)
├── src/
│   ├── app/                 # App shell, providers
│   ├── features/
│   │   ├── auth/
│   │   ├── marketplace/
│   │   ├── ai-aura/
│   │   ├── ar-preview/
│   │   ├── artist-dashboard/
│   │   ├── customer-dashboard/
│   │   └── admin-dashboard/
│   ├── shared/
│   │   ├── components/      # UI primitives
│   │   ├── hooks/
│   │   ├── utils/
│   │   ├── api/             # Axios + TanStack Query
│   │   └── styles/
│   ├── pages/               # Route components
│   └── main.tsx
├── package.json
├── tsconfig.json
├── tailwind.config.js
└── vite.config.ts
```

### 8.3 Design System
- **Colors:** Ink-inspired palette (deep blacks, warm paper, gold accents, jewel tones)
- **Typography:** 
  - Latin: "IBM Plex Sans" / "Space Grotesk"
  - Arabic: "Amiri" / "Scheherazade New"
  - Urdu: "Noto Nastaliq Urdu" / "Jameel Noori Nastaleeq"
- **Spacing:** 4px base unit
- **Border Radius:** 8px / 16px / full
- **Shadows:** Layered ink-wash shadows
- **Motion:** Respect prefers-reduced-motion

---

## 9. Backend Architecture (Laravel)

### 9.1 Project Structure
```
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/         # API controllers by feature
│   │   │   ├── Auth/        # Auth controllers
│   │   │   └── Admin/       # Admin controllers
│   │   ├── Middleware/
│   │   │   ├── RoleMiddleware.php
│   │   │   ├── VerifyCsrfToken.php
│   │   │   └── CorsMiddleware.php
│   │   └── Requests/        # Form requests
│   ├── Models/              # Eloquent models (MongoDB)
│   ├── Services/            # Business logic
│   │   ├── AI/AuraGenerationService.php
│   │   ├── AI/ModelTrainingService.php
│   │   ├── AR/PreviewService.php
│   │   ├── Payment/StripeService.php
│   │   ├── Shipping/ShippingService.php
│   │   └── Notification/NotificationService.php
│   ├── Jobs/                # Queue jobs
│   │   ├── GenerateCalligraphyJob.php
│   │   ├── TrainArtistModelJob.php
│   │   ├── ProcessOrderJob.php
│   │   └── SendNotificationJob.php
│   ├── Events/              # Event broadcasting
│   ├── Listeners/
│   ├── Policies/            # Authorization
│   ├── Rules/               # Custom validation
│   └── Traits/
├── config/
├── database/
│   ├── factories/
│   ├── seeders/
│   └── migrations/          # MongoDB doesn't use migrations, but for SQL tables
├── routes/
│   ├── api.php
│   ├── web.php
│   └── channels.php
├── storage/
├── tests/
└── artisan
```

### 9.2 Key Packages
- `mongodb/laravel-mongodb` - MongoDB Eloquent driver
- `spatie/laravel-permission` - Roles & permissions
- `laravel/sanctum` - API authentication
- `laravel/horizon` - Queue monitoring
- `predis/predis` - Redis client
- `spatie/laravel-medialibrary` - File uploads
- `intervention/image` - Image processing
- `laravel/scout` + `meilisearch/meilisearch-php` - Search
- `pusher/pusher-php-server` - Real-time
- `stripe/stripe-php` - Payments

---

## 10. Infrastructure & DevOps

### 10.1 Local Development
- Docker Compose: nginx + php-fpm + mongodb + redis + horizon + measlesearch
- Laravel Sail alternative for LAPM stack
- Mailhog for email testing
- MinIO for S3-compatible storage

### 10.2 Production (VPS/Cloud)
- **Server:** Ubuntu 22.04 + Apache + PHP-FPM 8.3
- **Database:** MongoDB Atlas or self-hosted replica set
- **Cache/Queue:** Redis Cluster
- **Search:** Meilisearch
- **Storage:** Cloudflare R2 / AWS S3
- **CDN:** Cloudflare
- **SSL:** Let's Encrypt (Certbot)
- **Monitoring:** Laravel Pulse + Sentry
- **CI/CD:** GitHub Actions → Deploy via SSH/Deployer

### 10.3 GPU Workers (AI Aura)
- Separate server(s) with NVIDIA GPUs
- Python FastAPI workers pulling from Redis queue
- Models stored on shared volume / S3
- Auto-scaling based on queue depth

---

## 11. Security Considerations

- **Authentication:** Sanctum tokens (SPA) + JWT (mobile), 2FA support
- **Authorization:** Policies on every model, role gates on routes
- **File Upload:** Validate MIME, size, scan for malware, rename, CDN delivery
- **Payment:** Never store card data, use Stripe Elements
- **AI Safety:** Content filter on prompts, rate limiting, watermark AI outputs
- **AR Privacy:** No camera data leaves device, explicit permission
- **Rate Limiting:** Per-user, per-endpoint (Sanctum + custom)
- **CORS:** Strict origin policy
- **Headers:** CSP, HSTS, X-Frame-Options, Referrer-Policy

---

## 12. Phased Implementation Plan

### Phase 1: Foundation (Weeks 1-6) ✓ START HERE
| Week | Backend | Frontend | DevOps |
|------|---------|----------|--------|
| 1 | Laravel + MongoDB setup, auth scaffolding | React + Vite + Tailwind setup, routing | Docker compose, CI pipeline |
| 2 | Multi-guard auth, RBAC, artist registration | Auth pages, role-based redirects | Staging env |
| 3 | Artwork CRUD, media library, categories | Marketplace browse, artwork detail | Image optimization |
| 4 | Cart, checkout, Stripe integration | Cart, checkout flow, payment UI | Webhook handling |
| 5 | Order management, artist dashboard | Customer orders, artist orders | Email notifications |
| 6 | Admin dashboard basics, search index | Admin UI, PWA config | Production deploy prep |

### Phase 2: AI Aura (Weeks 7-14)
| Week | Focus |
|------|-------|
| 7-8 | Style extraction pipeline, model training infrastructure |
| 9-10 | Generation API, prompt engineering, variant selection |
| 11-12 | Customer flow: generate → select → send to artist |
| 13 | Artist fulfillment workflow, pricing |
| 14 | Testing, optimization, cost monitoring |

### Phase 3: AR Preview (Weeks 15-22)
| Week | Focus |
|------|-------|
| 15-16 | WebXR integration, plane detection, auto-placement |
| 17-18 | Lighting estimation, scale accuracy, screenshot/share |
| 19 | Static fallback generator, room presets |
| 20 | iOS/Android compatibility, performance |
| 21-22 | Testing across devices, fallback UX |

### Phase 4: Polish & Launch (Weeks 23-36)
| Week | Focus |
|------|-------|
| 23-24 | 3D animated welcome page, hero experience |
| 25-26 | Advanced search, recommendations |
| 27-28 | Multi-language (RTL), accessibility |
| 29-30 | Native mobile app (React Native + Expo) |
| 31-32 | Push notifications, offline support |
| 33-34 | Advanced analytics, A/B testing |
| 35-36 | Load testing, security audit, launch |

---

## 13. Success Metrics (KPIs)

### Business
- GMV (Gross Merchandise Value) monthly
- Artist activation rate (% verified artists with >5 sales)
- Customer repeat purchase rate
- AI Aura conversion (generation → order)
- AR Preview engagement rate

### Technical
- API p95 < 200ms
- AI generation p95 < 30s
- AR session success rate > 80%
- Uptime > 99.9%
- Error rate < 0.1%

### User Experience
- Core Web Vitals: LCP < 2.5s, FID < 100ms, CLS < 0.1
- Mobile usability score > 90
- Accessibility score > 95

---

## 14. Budget Considerations

### Fixed Costs (Monthly)
- VPS (2x CPU, 8GB RAM): ~$50-100
- MongoDB Atlas (M10): ~$60
- Redis Cloud: ~$15
- Meilisearch Cloud: ~$30
- Cloudflare R2 + CDN: ~$10-50
- Domain + SSL: ~$15/year
- Sentry + Monitoring: ~$30
- **Total Base: ~$200-300/month**

### Variable Costs
- GPU Inference (A10G, per hour): ~$0.75-1.50
- Estimated 1000 generations/month: ~$150-300
- Model Training (per artist): ~$50-100
- Stripe Fees: 2.9% + $0.30 per transaction
- SMS/Email: ~$20-50

### Revenue Model
- Platform Commission: 15% on all sales
- AI Aura: Free preview, 5% on fulfilled custom orders
- Artist Subscriptions: $10-50/month (premium features)
- Featured Listings: $5-20/week

---

## 15. Next Steps

1. **Approve this SPEC** - Review and confirm requirements
2. **Set up repo** - GitHub with branch protection, CI
3. **Initialize Laravel + MongoDB** - Foundation
4. **Initialize React + Vite + Tailwind** - Frontend shell
5. **Begin Phase 1 Sprint 1** - Auth & RBAC

---

*Document Version: 1.0*  
*Created: 2026-12-04*  
*Stack: LAPM (Laravel, Apache, PHP, MongoDB)*  
*Target: Web PWA + Mobile App*