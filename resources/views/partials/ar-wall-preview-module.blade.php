<div class="ia-wall-preview-module"
     data-inkaura-wall-preview
     data-opencv-src="https://docs.opencv.org/4.x/opencv.js"
     @if(!empty($roomImageUrl)) data-room-src="{{ $roomImageUrl }}" @endif
     @if(!empty($artworkImageUrl)) data-artwork-src="{{ $artworkImageUrl }}" @endif>

    {{-- Existing photo preview --}}
    <div class="ia-wall-preview-toolbar">
        <label class="ia-wall-upload">
            <strong>1. Room / wall photo</strong>
            <span>Choose a room photo with the wall visible.</span>
            <input type="file" accept="image/*" data-wall-room-input>
        </label>

        <label class="ia-wall-upload">
            <strong>2. Calligraphy artwork</strong>
            <span>Choose the artwork you want to preview.</span>
            <input type="file" accept="image/*" data-wall-art-input>
        </label>
    </div>

    <div class="ia-wall-preview-actions">
        <button type="button" class="ia-wall-preview-btn ia-wall-preview-btn--primary" data-wall-auto-fit>
            Auto-Fit on Photo
        </button>
        <button type="button" class="ia-wall-preview-btn" data-wall-fine-tune aria-pressed="false">
            Adjust frame corners
        </button>
        <button type="button" class="ia-wall-preview-btn" data-wall-reset>
            Reset placement
        </button>
    </div>

    <div class="ia-wall-preview-status" data-wall-status role="status" aria-live="polite">
        Upload a room photo and artwork to start.
    </div>

    <div class="ia-wall-stage-shell">
        <div class="ia-wall-stage" data-wall-stage>
            <img class="ia-wall-room-image" data-wall-room-image alt="Room photo" draggable="false">

            <div class="ia-wall-frame" data-wall-art-frame aria-label="Artwork preview">
                <div class="ia-wall-frame__mat">
                    <img data-wall-art-image alt="Selected calligraphy artwork" draggable="false">
                </div>
            </div>

            <div class="ia-wall-handles" data-wall-handles hidden>
                <button type="button" class="ia-wall-handle" data-wall-corner="0" aria-label="Move top left corner"></button>
                <button type="button" class="ia-wall-handle" data-wall-corner="1" aria-label="Move top right corner"></button>
                <button type="button" class="ia-wall-handle" data-wall-corner="2" aria-label="Move bottom right corner"></button>
                <button type="button" class="ia-wall-handle" data-wall-corner="3" aria-label="Move bottom left corner"></button>
            </div>
        </div>
    </div>

    <p class="ia-wall-help">
        Photo preview estimates the wall area from the uploaded image. Adjust the corners if needed.
    </p>

    {{-- New live AR preview --}}
    <section class="ia-live-ar" data-ia-live-ar>
        <div class="ia-live-ar__heading">
            <h3>Live AR Wall Preview</h3>
            <p>See your selected calligraphy on your actual wall using your phone camera.</p>
        </div>

        <div class="ia-live-ar__actions">
            <button type="button" class="ia-wall-preview-btn ia-wall-preview-btn--primary" data-ar-start>
                Open Live AR Camera
            </button>

            <button type="button" class="ia-wall-preview-btn" data-ar-place disabled>
                Place Artwork on Wall
            </button>

            <button type="button" class="ia-wall-preview-btn" data-ar-reset disabled>
                Remove Artwork
            </button>

            <button type="button" class="ia-wall-preview-btn" data-ar-stop disabled>
                Stop Camera
            </button>
        </div>

        <div class="ia-live-ar__status" data-ar-status role="status" aria-live="polite">
            Select an artwork above, then open Live AR Camera on a supported phone.
        </div>

        <div class="ia-live-ar__viewport" data-ar-viewport>
            <div class="ia-live-ar__placeholder" data-ar-placeholder>
                Live camera preview will appear here.
            </div>
        </div>

        <p class="ia-wall-help">
            Move your phone slowly and point the center reticle at a visible wall.
            When the reticle is on the wall, tap Place Artwork.
        </p>
    </section>
</div>

<script type="module" src="{{ asset('js/inkaura-live-ar.js') }}"></script>