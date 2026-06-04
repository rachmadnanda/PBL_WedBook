@extends('layouts.main-layout')

@section('title', $edit ? 'Edit Template' : 'Buat Template Baru')

@section('styles')
<link rel="stylesheet" href="https://unpkg.com/grapesjs/dist/css/grapes.min.css">
<link rel="stylesheet" href="https://unpkg.com/grapesjs-preset-newsletter/dist/grapesjs-preset-newsletter.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    /* Template Library */
    .template-library {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 40px 30px;
        margin-bottom: 30px;
        border-radius: 12px;
        color: white;
    }

    .template-library h2 {
        margin-top: 0;
        font-size: 28px;
        margin-bottom: 10px;
    }

    .template-library p {
        margin-bottom: 25px;
        font-size: 15px;
        opacity: 0.9;
    }

    .templates-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }

    .template-card {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        padding: 20px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        color: white;
    }

    .template-card:hover {
        background: rgba(255, 255, 255, 0.25);
        border-color: rgba(255, 255, 255, 0.4);
        transform: translateY(-4px);
    }

    .template-icon {
        font-size: 48px;
        margin-bottom: 12px;
    }

    .template-card h3 {
        margin: 0 0 8px 0;
        font-size: 16px;
        font-weight: 600;
    }

    .template-card p {
        margin: 0;
        font-size: 13px;
        opacity: 0.85;
    }

    .template-card.selected {
        background: rgba(255, 255, 255, 0.3);
        border-color: rgba(255, 255, 255, 0.8);
        box-shadow: 0 0 20px rgba(255, 255, 255, 0.3);
    }

    .template-card .check-mark {
        display: none;
        font-size: 24px;
        margin-bottom: 8px;
    }

    .template-card.selected .check-mark {
        display: block;
    }

    /* Builder Section */
    .builder-section {
        background: white;
        border-radius: 12px;
        border: 1px solid #e0e0e0;
        overflow: hidden;
    }

    .builder-header {
        background: #f8f9fa;
        padding: 20px;
        border-bottom: 1px solid #e0e0e0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .builder-header h3 {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
    }

    .builder-options {
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .option-group {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .option-group label {
        font-size: 13px;
        font-weight: 500;
        color: #333;
        margin: 0;
    }

    .form-check {
        margin: 0;
    }

    .form-check-input {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    .builder-container {
        display: flex;
        height: 700px;
        background: #fff;
        overflow: hidden;
    }

    .builder-sidebar {
        width: 260px;
        background: #faf9f8;
        border-right: 1px solid #e0e0e0;
        overflow-y: auto;
        flex-shrink: 0;
    }

    .builder-main {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    #gjs {
        flex: 1;
        background: #fff;
    }

    .gjs-cv-canvas {
        background-color: #f9f9f9 !important;
    }

    .gjs-block {
        width: calc(50% - 5px);
        min-height: auto;
        margin: 5px;
        padding: 10px;
        background: white;
        border: 1px solid #e0e0e0;
        border-radius: 4px;
    }

    .gjs-block:hover {
        background: #f5f5f5;
        border-color: #667eea;
    }

    /* Save Status */
    .save-status {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: white;
        padding: 15px 25px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        font-size: 13px;
        color: #666;
        z-index: 999;
        animation: slideIn 0.3s ease;
    }

    .save-status.success {
        color: #10b981;
        background: #f0fdf4;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .form-section {
        margin-top: 30px;
        padding: 25px;
        background: white;
        border-radius: 12px;
        border: 1px solid #e0e0e0;
    }

    .form-section h3 {
        margin: 0 0 20px 0;
        font-size: 16px;
        font-weight: 600;
        color: #333;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 500;
        color: #333;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        font-size: 13px;
    }

    .button-group {
        display: flex;
        gap: 10px;
        margin-top: 20px;
    }

    .btn {
        padding: 12px 24px;
        border-radius: 6px;
        border: none;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    }

    .btn-secondary {
        background: #f3f4f6;
        color: #333;
        border: 1px solid #e5e7eb;
    }

    .btn-secondary:hover {
        background: #e5e7eb;
    }

    .btn-sm {
        padding: 8px 16px;
        font-size: 12px;
    }

    .tabs {
        display: flex;
        border-bottom: 2px solid #e0e0e0;
        margin-bottom: 20px;
    }

    .tab-btn {
        padding: 12px 24px;
        background: none;
        border: none;
        font-size: 14px;
        font-weight: 500;
        color: #999;
        cursor: pointer;
        position: relative;
        transition: color 0.2s;
    }

    .tab-btn.active {
        color: #667eea;
    }

    .tab-btn.active::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        right: 0;
        height: 2px;
        background: #667eea;
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }

    .hidden {
        display: none;
    }

    .alert {
        padding: 15px;
        border-radius: 6px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .alert-info {
        background: #f0f4ff;
        color: #667eea;
        border-left: 4px solid #667eea;
    }
</style>
@endsection

@section('content')
<div class="container-fluid" style="max-width: 1400px; margin: 0 auto; padding: 0 20px;">

    <!-- Template Library Section -->
    <div class="template-library">
        <h2>✨ Pilih Desain Template</h2>
        <p>Mulai dengan desain yang sudah jadi atau buat dari awal</p>
        
        <div class="templates-grid" id="templatesGrid">
            <!-- Akan diisi via JavaScript -->
        </div>
    </div>

    <!-- Builder Section -->
    <div class="builder-section">
        <div class="builder-header">
            <h3>🎨 Web Builder (Drag & Drop)</h3>
            <div class="builder-options">
                <div class="option-group">
                    <label for="includeQrCode">
                        <input type="checkbox" id="includeQrCode" class="form-check-input">
                        Sertakan QR Code
                    </label>
                </div>
                <div class="option-group">
                    <label for="includeMapLink">
                        <input type="checkbox" id="includeMapLink" class="form-check-input">
                        Sertakan Google Maps
                    </label>
                </div>
            </div>
        </div>

        <div class="builder-container">
            <div class="builder-sidebar">
                <div id="blocks" style="padding: 10px;"></div>
            </div>
            <div class="builder-main">
                <div id="gjs" style="height: 100%;"></div>
            </div>
        </div>
    </div>

    <!-- Settings Section -->
    <form action="{{ $edit ? route('invitation-templates.update', [$event, $template]) : route('invitation-templates.store', $event) }}" 
          method="POST" 
          enctype="multipart/form-data"
          class="form-section">
        @csrf
        @if($edit) @method('PUT') @endif

        <div class="tabs">
            <button type="button" class="tab-btn active" onclick="switchTab('web-settings')">Web Template</button>
            <button type="button" class="tab-btn" onclick="switchTab('image-settings')">Image Template</button>
        </div>

        <!-- Web Settings Tab -->
        <div id="web-settings" class="tab-content active">
            <div class="form-group">
                <label for="template_name">Nama Template</label>
                <input type="text" id="template_name" name="template_name" 
                       value="{{ $template->template_name ?? '' }}" 
                       placeholder="e.g. Undangan Pernikahan 2024"
                       required>
            </div>

            <div class="form-group hidden">
                <input type="hidden" name="invitation_type" id="invitationType" value="web">
                <input type="hidden" name="gjs_html" id="gjsHtml">
                <input type="hidden" name="gjs_css" id="gjsCss">
                <input type="hidden" name="gjs_components" id="gjsComponents">
            </div>

            <div class="alert alert-info">
                <strong>💡 Tips:</strong> Gunakan placeholder khusus dalam template: 
                [[GUEST_NAME]], [[GROOM_NAME]], [[BRIDE_NAME]], [[EVENT_DATE]], [[EVENT_TIME]], 
                [[VENUE_NAME]], [[QR_CODE]], [[RSVP_LINK]]
            </div>
        </div>

        <!-- Image Settings Tab -->
        <div id="image-settings" class="tab-content">
            <div class="form-group">
                <label for="template_image">Upload Template Image</label>
                <input type="file" id="template_image" name="template_image" accept="image/*">
            </div>

            <div class="form-group">
                <label for="qr_position">Posisi QR Code pada Image</label>
                <select id="qr_position" name="qr_position">
                    <option value="top-right">Kanan Atas</option>
                    <option value="top-left">Kiri Atas</option>
                    <option value="bottom-right">Kanan Bawah</option>
                    <option value="bottom-left">Kiri Bawah</option>
                    <option value="center">Tengah</option>
                </select>
            </div>
        </div>

        <div class="button-group">
            <button type="submit" class="btn btn-primary">
                {{ $edit ? '✓ Simpan Perubahan' : '✓ Buat Template' }}
            </button>
            <a href="{{ route('invitation-templates.index', $event) }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>

</div>

<!-- Save Status Indicator -->
<div id="saveStatus" class="save-status hidden">
    <i class="fas fa-check-circle"></i> Perubahan disimpan
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/grapesjs/dist/grapes.min.js"></script>
<script src="https://unpkg.com/grapesjs-preset-newsletter/dist/grapesjs-preset-newsletter.min.js"></script>
<script src="https://unpkg.com/qrious@4.0.2/dist/qrious.min.js"></script>

<script>
    const eventId = {{ $event->id }};
    const templateId = {{ $template->id ?? 'null' }};
    const isEdit = {{ $edit ? 'true' : 'false' }};

    let editor = null;
    let selectedTemplateKey = null;
    let isAutoSaving = false;

    // Initialize
    document.addEventListener('DOMContentLoaded', async () => {
        loadTemplateLibrary();
        initializeEditor();
        setupEventListeners();
        
        if (isEdit) {
            loadExistingTemplate();
        }
    });

    // Load Template Library
    async function loadTemplateLibrary() {
        try {
            const response = await fetch(`/events/${eventId}/templates/library/templates`);
            const data = await response.json();

            if (data.success) {
                const grid = document.getElementById('templatesGrid');
                grid.innerHTML = '';

                Object.entries(data.templates).forEach(([key, template]) => {
                    const card = document.createElement('div');
                    card.className = 'template-card';
                    card.innerHTML = `
                        <div class="check-mark">✓</div>
                        <div class="template-icon">${template.thumbnail}</div>
                        <h3>${template.name}</h3>
                        <p>${template.description}</p>
                    `;

                    card.onclick = () => selectTemplate(key, card);
                    grid.appendChild(card);
                });
            }
        } catch (error) {
            console.error('Error loading templates:', error);
        }
    }

    // Select Template
    function selectTemplate(key, cardElement) {
        // Remove previous selection
        document.querySelectorAll('.template-card').forEach(card => {
            card.classList.remove('selected');
        });

        // Mark as selected
        cardElement.classList.add('selected');
        selectedTemplateKey = key;

        // Load template
        loadTemplateToEditor(key);
    }

    // Load Template to Editor
    async function loadTemplateToEditor(templateKey) {
        try {
            const response = await fetch('/events/' + eventId + '/templates/library/load', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ template_key: templateKey })
            });

            const data = await response.json();
            if (data.success) {
                const template = data.data;
                
                // Load HTML to editor
                editor.setComponents(template.gjs_html);
                editor.setStyle(template.gjs_css);

                // Update checkboxes
                document.getElementById('includeQrCode').checked = template.include_qr_code;
                document.getElementById('includeMapLink').checked = template.include_map_link;

                // Auto-add QR element if needed
                if (template.include_qr_code && !template.gjs_html.includes('[[QR_CODE]]')) {
                    addQrCodeBlock();
                }

                showSaveStatus('Template dimuat!');
            }
        } catch (error) {
            console.error('Error loading template:', error);
        }
    }

    // Initialize Editor
    function initializeEditor() {
        editor = grapesjs.init({
            container: '#gjs',
            fromElement: false,
            height: '100%',
            storageManager: false,
            plugins: ['grapesjs-preset-newsletter'],
            pluginOpts: {
                'grapesjs-preset-newsletter': {}
            }
        });

        // Add Custom Blocks
        addCustomBlocks();
    }

    // Add Custom Blocks
    function addCustomBlocks() {
        const bm = editor.BlockManager;

        const weddingBlocks = [
            {
                id: 'guest-name',
                label: '👤 Nama Tamu',
                content: '<h2 style="text-align: center; color: #333; font-size: 24px; margin: 20px 0;">[[GUEST_NAME]]</h2>'
            },
            {
                id: 'qr-code',
                label: '🔳 QR Code',
                content: '<div style="text-align: center; margin: 20px 0;">[[QR_CODE]]</div>'
            },
            {
                id: 'hero-section',
                label: '🖼️ Hero Section',
                content: `<div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 60px 20px; text-align: center;">
                    <h1 style="font-size: 48px; margin: 0;">[[GROOM_NAME]] & [[BRIDE_NAME]]</h1>
                </div>`
            },
            {
                id: 'date-time',
                label: '📅 Tanggal & Waktu',
                content: `<div style="text-align: center; padding: 20px; background: #f5f5f5; border-radius: 8px; margin: 20px 0;">
                    <p style="color: #666; margin: 0;">📅 [[EVENT_DATE]]</p>
                    <p style="color: #666; margin: 10px 0 0 0;">🕐 [[EVENT_TIME]]</p>
                    <p style="color: #666; margin: 10px 0 0 0;">📍 [[VENUE_NAME]]</p>
                </div>`
            },
            {
                id: 'rsvp-section',
                label: '✓ RSVP Section',
                content: '<a href="[[RSVP_LINK]]" style="display: inline-block; padding: 12px 40px; background: #667eea; color: white; text-decoration: none; border-radius: 4px; text-align: center; margin: 20px 0;">KONFIRMASI KEHADIRAN</a>'
            }
        ];

        weddingBlocks.forEach(block => {
            bm.add(block.id, {
                label: block.label,
                content: block.content,
                category: 'Wedding Elements'
            });
        });

        // Basic blocks
        const basicBlocks = [
            { id: 'text-block', label: '📝 Text', content: '<p>Text content</p>' },
            { id: 'heading-block', label: '# Heading', content: '<h2>Heading</h2>' },
            { id: 'image-block', label: '🖼️ Image', content: '<img src="" alt="" style="width: 100%; height: auto;">' },
            { id: 'spacer-block', label: '⬜ Spacer', content: '<div style="height: 20px;"></div>' },
        ];

        basicBlocks.forEach(block => {
            bm.add(block.id, {
                label: block.label,
                content: block.content,
                category: 'Basic Elements'
            });
        });
    }

    // Add QR Code Block
    function addQrCodeBlock() {
        const blocks = editor.Blocks.getAll();
        const qrBlock = blocks.find(b => b.get('id') === 'qr-code');
        
        if (qrBlock) {
            editor.addComponents(qrBlock.get('content'));
        }
    }

    // Setup Event Listeners
    function setupEventListeners() {
        document.getElementById('includeQrCode').addEventListener('change', (e) => {
            if (e.target.checked) {
                addQrCodeBlock();
                updateQrOption(true);
            }
        });

        document.getElementById('includeMapLink').addEventListener('change', (e) => {
            updateMapOption(e.target.checked);
        });

        // Auto-save
        editor.on('component:update', debounce(autoSaveTemplate, 2000));
        editor.on('style:update', debounce(autoSaveTemplate, 2000));
    }

    // Auto-save Template
    async function autoSaveTemplate() {
        if (isAutoSaving || !isEdit || !editor) return;

        isAutoSaving = true;
        const html = editor.getHtml();
        const css = editor.getCss();
        const components = JSON.stringify(editor.getComponents());

        try {
            const response = await fetch(`/events/${eventId}/templates/${templateId}/draft`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    gjs_html: html,
                    gjs_css: css,
                    gjs_components: components
                })
            });

            showSaveStatus('Perubahan disimpan');
        } catch (error) {
            console.error('Error saving:', error);
        } finally {
            isAutoSaving = false;
        }
    }

    // Update QR Option
    async function updateQrOption(value) {
        if (!isEdit) return;

        try {
            await fetch(`/events/${eventId}/templates/${templateId}/qr-option`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ include_qr_code: value })
            });
        } catch (error) {
            console.error('Error updating QR option:', error);
        }
    }

    // Update Map Option
    function updateMapOption(value) {
        // Similar to QR
    }

    // Load Existing Template (for edit)
    async function loadExistingTemplate() {
        try {
            const response = await fetch(`/events/${eventId}/templates/${templateId}/data`);
            const data = await response.json();

            if (data.success) {
                const template = data.data;
                editor.setComponents(template.gjs_html);
                editor.setStyle(template.gjs_css);
                document.getElementById('includeQrCode').checked = template.include_qr_code;
                document.getElementById('includeMapLink').checked = template.include_map_link;
            }
        } catch (error) {
            console.error('Error loading template:', error);
        }
    }

    // Form Submission
    document.querySelector('form').addEventListener('submit', (e) => {
        document.getElementById('gjsHtml').value = editor.getHtml();
        document.getElementById('gjsCss').value = editor.getCss();
        document.getElementById('gjsComponents').value = JSON.stringify(editor.getComponents());
    });

    // Utilities
    function debounce(func, wait) {
        let timeout;
        return (...args) => {
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, args), wait);
        };
    }

    function showSaveStatus(message) {
        const status = document.getElementById('saveStatus');
        status.textContent = message;
        status.classList.remove('hidden');
        status.classList.add('success');

        setTimeout(() => {
            status.classList.add('hidden');
        }, 3000);
    }

    function switchTab(tabName) {
        document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));

        document.getElementById(tabName).classList.add('active');
        event.target.classList.add('active');
    }
</script>
@endsection
