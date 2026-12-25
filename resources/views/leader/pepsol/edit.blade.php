@extends('layouts.leader')

@push('styles')
    @vite('resources/css/pages/leader-lesson-form.css')
    @vite('resources/css/pages/leader-lesson-edit.css')
@endpush

@section('content')
    <main class="container-fluid page-shell px-3 px-md-4 py-4">
        <x-page-title title="Edit Discipleship Module" active="Edit Discipleship Module" home="Discipleship"
            :home-route="route('leader.pepsol.index')" />

        @if ($errors->any())
            <aside class="alert alert-danger mb-4" role="alert">
                <ul class="mb-0 pl-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </aside>
        @endif

        <output id="toast-region" aria-live="polite"></output>

        <form id="pepsolForm" action="{{ route('leader.pepsol.update', $pepsol->id) }}" method="POST"
            enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')
            <input type="hidden" name="lesson_id" value="{{ $firstLesson?->id }}">

            @if ($pepsol->lessons->count() > 1)
                <nav class="lesson-tabs" aria-label="Sessions in this module">
                    @foreach ($pepsol->lessons as $lesson)
                        <a href="{{ route('leader.pepsol.edit', ['pepsol' => $pepsol->id, 'lesson' => $lesson->id]) }}"
                            @class(['is-current' => $lesson->is($firstLesson)]) @if ($lesson->is($firstLesson)) aria-current="page" @endif>
                            {{ $loop->iteration }}. {{ $lesson->title }}
                        </a>
                    @endforeach
                </nav>
            @endif

            <section class="ewm-card" aria-labelledby="module-info-heading">
                <header class="ewm-card-header d-flex align-items-center justify-content-between"
                    onclick="toggleSection(this)" role="button" tabindex="0" aria-expanded="true">
                    <div>
                        <h2 class="ewm-card-title" id="module-info-heading">Module Information</h2>
                        <p class="ewm-card-subtitle">Ministry category, type, status, description, guidelines, and
                            orientation</p>
                    </div>
                    <span class="ewm-toggle-icon" data-open="true" aria-hidden="true">
                        <i class="ti-angle-down"></i>
                    </span>
                </header>

                <div class="ewm-card-body" id="body-info">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="f-cat" class="form-label">
                                Category <span class="text-optional">— optional</span>
                            </label>
                            <select id="f-cat" name="category" class="form-select">
                                <option value="">Select a category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category', $pepsol->pepsol_category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="f-type" class="form-label">
                                Type <span class="text-optional">— optional</span>
                            </label>
                            <select id="f-type" name="type" class="form-select">
                                <option value="">Select a type</option>
                                @foreach ($types as $type)
                                    <option value="{{ $type->id }}"
                                        {{ old('type', $pepsol->pepsol_type_id) == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 mb-4">
                            <fieldset>
                                <legend class="form-label">Status</legend>
                                <div class="status-pills">
                                    <label class="status-pill-label" for="status-published">
                                        <input type="radio" id="status-published" name="status" value="published"
                                            {{ old('status', $pepsol->status) === 'published' ? 'checked' : '' }}>
                                        <span class="status-dot" aria-hidden="true"></span>
                                        Published
                                    </label>
                                    <label class="status-pill-label" for="status-draft">
                                        <input type="radio" id="status-draft" name="status" value="draft"
                                            {{ old('status', $pepsol->status) === 'draft' ? 'checked' : '' }}>
                                        <span class="status-dot" aria-hidden="true"></span>
                                        Draft
                                    </label>
                                </div>
                            </fieldset>
                        </div>

                        <div class="col-12 mb-4">
                            <label for="ta-desc" class="form-label">
                                Description <span class="text-optional">— optional</span>
                            </label>
                            <textarea id="ta-desc" name="description" class="form-control content-textarea"
                                placeholder="Describe what this module covers, who it's for, and what members will grow in spiritually...">{{ old('description', $pepsol->description) }}</textarea>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="ta-guidelines" class="form-label">
                                Guidelines <span class="text-optional">— optional</span>
                            </label>
                            <textarea id="ta-guidelines" name="guidelines" class="form-control content-textarea"
                                placeholder="Community guidelines or fellowship participation expectations...">{{ old('guidelines', $pepsol->guidelines) }}</textarea>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="ta-orient" class="form-label">
                                Orientation <span class="text-optional">— optional</span>
                            </label>
                            <textarea id="ta-orient" name="orientation" class="form-control content-textarea"
                                placeholder="A pastoral welcome note or orientation for new members joining this group...">{{ old('orientation', $pepsol->orientation) }}</textarea>
                        </div>
                    </div>
                </div>
            </section>

            <section class="ewm-card" aria-labelledby="teaching-session-heading">
                <header class="ewm-card-header d-flex align-items-center justify-content-between"
                    onclick="toggleSection(this)" role="button" tabindex="0" aria-expanded="true">
                    <div>
                        <h2 class="ewm-card-title" id="teaching-session-heading">Teaching Session</h2>
                        <p class="ewm-card-subtitle">One teaching session with sections and content blocks</p>
                    </div>
                    <span class="ewm-toggle-icon" data-open="true" aria-hidden="true">
                        <i class="ti-angle-down"></i>
                    </span>
                </header>

                <div class="ewm-card-body" id="body-lessons">
                    <header class="d-flex align-items-center mb-4">
                        <span class="lesson-badge mr-2" aria-hidden="true">{{ $firstLesson ? $pepsol->lessons->search(fn($lesson) => $lesson->is($firstLesson)) + 1 : 1 }}</span>
                        <h3 class="mb-0 font-weight-bold" id="ld-1">{{ $firstLesson->title ?? 'Session 1' }}</h3>
                    </header>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="pepsol-name" class="form-label">
                                Name <span class="text-danger" aria-label="required">*</span>
                            </label>
                            <select id="pepsol-name" name="pepsol_name_id" class="form-select" required>
                                <option value="">Select a Name</option>
                                @foreach ($names as $name)
                                    <option value="{{ $name->id }}"
                                        {{ old('pepsol_name_id', $firstLesson->pepsol_name_id ?? '') == $name->id ? 'selected' : '' }}>
                                        {{ $name->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="pepsol-topic" class="form-label">
                                Topic <span class="text-danger" aria-label="required">*</span>
                            </label>
                            <select id="pepsol-topic" name="pepsol_topic_id" class="form-select" required>
                                <option value="">Select a Topic</option>
                                @foreach ($topics as $topic)
                                    <option value="{{ $topic->id }}"
                                        {{ old('pepsol_topic_id', $firstLesson->pepsol_topic_id ?? '') == $topic->id ? 'selected' : '' }}>
                                        {{ $topic->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="lesson-title-1" class="form-label">
                                Title <span class="text-danger" aria-label="required">*</span>
                            </label>
                            <input type="text" id="lesson-title-1" name="lesson_title" class="form-control"
                                placeholder="e.g. Walking in the Spirit" oninput="onLessonTitleChange(this.value)"
                                value="{{ old('lesson_title', $firstLesson->title ?? '') }}" required>
                            <div class="invalid-feedback d-block" id="err-lesson-title" style="display:none!important"
                                role="alert">
                                Please enter a session title.
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="lesson-subtitle-1" class="form-label">
                                Subtitle <span class="text-optional">— optional</span>
                            </label>
                            <input type="text" id="lesson-subtitle-1" name="lesson_subtitle" class="form-control"
                                placeholder="e.g. A study on Galatians 5"
                                value="{{ old('lesson_subtitle', $firstLesson->subtitle ?? '') }}">
                        </div>

                        <div class="col-12 mb-4">
                            <label for="ta-lsum-1" class="form-label">
                                Summary <span class="text-optional">— optional</span>
                            </label>
                            <textarea id="ta-lsum-1" name="lesson_summary" class="form-control content-textarea"
                                placeholder="What spiritual truths or biblical principles will members explore?">{{ old('lesson_summary', $firstLesson->summary ?? '') }}</textarea>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="lesson-cover" class="form-label">
                                Cover Image <span class="text-optional">— optional</span>
                            </label>
                            @if ($firstLesson && $firstLesson->image)
                                <div class="existing-file">
                                    <img src="{{ asset($firstLesson->image) }}" alt="Current cover">
                                    <div>
                                        <span class="text-muted small">Current image</span>
                                        <div class="form-check mt-1">
                                            <input class="form-check-input" type="checkbox" name="remove_lesson_cover"
                                                value="1" id="removeCover">
                                            <label class="form-check-label small" for="removeCover">Remove image</label>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            <input type="file" id="lesson-cover" name="lesson_cover" accept="image/*"
                                class="form-control">
                            <small class="text-muted">Upload a new image to replace the existing one</small>
                        </div>

                        <div class="col-12">
                            <header class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                                <h4 class="section-mini-title mb-0">Sections</h4>
                                <button type="button" class="btn btn-primary btn-sm" id="btn-add-part-1"
                                    onclick="addPart(1)" aria-label="Add new section">
                                    <i class="ti-plus mr-1" aria-hidden="true"></i> Add Section
                                </button>
                            </header>
                            <div id="parts-1" role="list" aria-label="Lesson sections"></div>
                        </div>
                    </div>
                </div>
            </section>

            <footer>
                <x-buttons.form-action primaryTitle="Update Module" primaryId="updatePepsolBtn" :cancel-route="route('leader.pepsol.index')" />
            </footer>
        </form>
    </main>
@endsection

@push('scripts')
    <script src="{{ asset('js/leader/lesson-form.js') }}?v={{ @filemtime(public_path('js/leader/lesson-form.js')) }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if ($errors->any())
                // The page came back with an error: show what was typed, not what is saved.
                const typed = @json(old('existing_parts', []));

                Object.entries(typed).forEach(([id, part]) => {
                    loadExistingPart({
                        id: id,
                        part_key: part.part_key,
                        blocks: Object.entries(part.blocks || {}).map(([blockId, block]) => ({
                            ...block,
                            id: blockId
                        }))
                    });
                    restoreBlocks(`existing_part_${id}`, part.new_blocks);
                });
                restoreParts(@json(old('new_parts', [])));
            @elseif ($firstLesson)
                @foreach ($firstLesson->parts as $part)
                    loadExistingPart(@json($part));
                @endforeach
            @endif
        });

        function loadExistingPart(part) {
            partCounter++;
            const partId = `existing_part_${part.id}`;

            const pillsHtml = PART_TYPES.map(t => `
                <input type="radio" class="btn-check" name="existing_parts[${part.id}][part_key]" id="pt-${partId}-${t.key}" value="${t.key}" ${part.part_key === t.key ? 'checked' : ''} onchange="updatePartTypeLabel('${partId}', '${t.key}', '${t.label}'); updatePartTypeButtonsState('${partId}');">
                <label class="btn btn-outline-secondary btn-sm" id="lbl-${partId}-${t.key}" for="pt-${partId}-${t.key}">${t.label}</label>
            `).join('');

            const blockButtonsHtml = BLOCK_TYPES.map(bt => `
                <button type="button" class="add-block-btn" onclick="addBlock('${partId}','${bt.key}')" aria-label="Add ${bt.label} block">
                    <i class="${bt.icon}" aria-hidden="true"></i> ${bt.label}
                </button>
            `).join('');

            const partTypeLabel = PART_TYPES.find(t => t.key === part.part_key)?.label || 'Unset';

            const el = document.createElement('div');
            el.className = 'part-card';
            el.id = partId;
            el.setAttribute('role', 'listitem');
            el.setAttribute('aria-labelledby', `pname-${partId}`);

            el.innerHTML = `
                <header class="part-card-header d-flex align-items-center justify-content-between" onclick="togglePartCard('${partId}', event)" role="button" tabindex="0" aria-expanded="true">
                    <div class="d-flex align-items-center flex-wrap" style="gap:8px;">
                        <span class="badge-soft secondary" id="ptag-${partId}">${partTypeLabel}</span>
                        <span class="font-weight-bold" id="pname-${partId}">${partTypeLabel} Section</span>
                        <span class="part-block-count" id="pbc-${partId}" aria-label="0 blocks">0 blocks</span>
                    </div>
                    <div class="d-flex align-items-center" style="gap:8px;">
                        <span class="part-chevron" id="pchev-${partId}" aria-hidden="true"><i class="ti-angle-down"></i></span>
                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="removePart('${partId}', event)" aria-label="Remove section">Remove</button>
                    </div>
                </header>
                <div class="card-body-collapse" id="pcollapse-${partId}">
                    <div class="part-card-body">
                        <fieldset class="mb-4">
                            <legend class="form-label">Section Type <span class="text-danger" aria-label="required">*</span></legend>
                            <div class="part-type-pills">${pillsHtml}</div>
                        </fieldset>
                        <header class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                            <h5 class="section-mini-title mb-0">Content Blocks</h5>
                            <nav class="blocks-toolbar" aria-label="Add content blocks">
                                ${blockButtonsHtml}
                            </nav>
                        </header>
                        <div id="blocks-${partId}" role="list" aria-label="Content blocks for this section"></div>
                    </div>
                </div>
            `;

            document.getElementById('parts-1').appendChild(el);

            if (part.blocks && part.blocks.length > 0) {
                part.blocks.forEach(block => {
                    loadExistingBlock(partId, part.id, block);
                });
            }

            updatePartBlockCount(partId);
            updatePartTypeButtonsState();
        }

        function loadExistingBlock(partId, partDbId, block) {
            blockCounter++;
            const blockId = `existing_block_${block.id}`;
            const container = document.getElementById('blocks-' + partId);
            const blockCount = container.children.length;

            let bodyHtml = '';
            const blockType = block.block_type;
            const content = block.content || '';
            const reference = block.reference || '';
            const media = block.media || '';

            switch (blockType) {
                case 'heading':
                    bodyHtml = `
                        <div class="mb-3">
                            <label for="content-${blockId}" class="form-label">Heading Text</label>
                            <textarea id="content-${blockId}" name="existing_parts[${partDbId}][blocks][${block.id}][content]" class="form-control content-textarea" placeholder="Enter heading text...">${escapeHtml(content)}</textarea>
                        </div>`;
                    break;
                case 'subheading':
                    bodyHtml = `
                        <div class="mb-3">
                            <label for="content-${blockId}" class="form-label">Subheading Text</label>
                            <textarea id="content-${blockId}" name="existing_parts[${partDbId}][blocks][${block.id}][content]" class="form-control content-textarea" placeholder="Enter subheading text...">${escapeHtml(content)}</textarea>
                        </div>`;
                    break;
                case 'paragraph':
                    bodyHtml = `
                        <div class="mb-3">
                            <label for="content-${blockId}" class="form-label">Content</label>
                            <textarea id="content-${blockId}" name="existing_parts[${partDbId}][blocks][${block.id}][content]" class="form-control content-textarea" placeholder="Write the teaching content or message notes here...">${escapeHtml(content)}</textarea>
                        </div>`;
                    break;
                case 'quote':
                    bodyHtml = `
                        <div class="mb-3">
                            <label for="content-${blockId}" class="form-label">Quote</label>
                            <textarea id="content-${blockId}" name="existing_parts[${partDbId}][blocks][${block.id}][content]" class="form-control content-textarea" placeholder="Enter the quote here...">${escapeHtml(content)}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="reference-${blockId}" class="form-label">Reference <span class="text-optional">— optional</span></label>
                            <input type="text" id="reference-${blockId}" name="existing_parts[${partDbId}][blocks][${block.id}][reference]" class="form-control" placeholder="e.g. John Piper, Desiring God" value="${escapeHtml(reference)}">
                        </div>`;
                    break;
                case 'scripture':
                    bodyHtml = `
                        <div class="mb-3">
                            <label for="content-${blockId}" class="form-label">Scripture Text</label>
                            <textarea id="content-${blockId}" name="existing_parts[${partDbId}][blocks][${block.id}][content]" class="form-control content-textarea" placeholder="Enter the scripture passage...">${escapeHtml(content)}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="reference-${blockId}" class="form-label">Scripture Reference <span class="text-optional">— optional</span></label>
                            <input type="text" id="reference-${blockId}" name="existing_parts[${partDbId}][blocks][${block.id}][reference]" class="form-control" placeholder="e.g. John 3:16" value="${escapeHtml(reference)}">
                        </div>`;
                    break;
                case 'question':
                    bodyHtml = `
                        <div class="mb-3">
                            <label for="content-${blockId}" class="form-label">Question</label>
                            <textarea id="content-${blockId}" name="existing_parts[${partDbId}][blocks][${block.id}][content]" class="form-control content-textarea" placeholder="Enter the discussion or reflection question...">${escapeHtml(content)}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="reference-${blockId}" class="form-label">Reference <span class="text-optional">— optional</span></label>
                            <input type="text" id="reference-${blockId}" name="existing_parts[${partDbId}][blocks][${block.id}][reference]" class="form-control" placeholder="e.g. Related scripture or source" value="${escapeHtml(reference)}">
                        </div>`;
                    break;
                case 'prayer':
                    bodyHtml = `
                        <div class="mb-3">
                            <label for="content-${blockId}" class="form-label">Prayer</label>
                            <textarea id="content-${blockId}" name="existing_parts[${partDbId}][blocks][${block.id}][content]" class="form-control content-textarea" placeholder="Enter the prayer text...">${escapeHtml(content)}</textarea>
                        </div>`;
                    break;
                case 'list':
                    bodyHtml = `
                        <div class="mb-3">
                            <label for="content-${blockId}" class="form-label">List Items</label>
                            <textarea id="content-${blockId}" name="existing_parts[${partDbId}][blocks][${block.id}][content]" class="form-control content-textarea" placeholder="Enter list items, one per line...">${escapeHtml(content)}</textarea>
                            <small class="text-muted">Enter each item on a new line</small>
                        </div>`;
                    break;
                case 'divider':
                    bodyHtml = `
                        <div class="mb-3">
                            <input type="hidden" name="existing_parts[${partDbId}][blocks][${block.id}][content]" value="">
                            <p class="text-muted mb-0">A visual divider will be displayed between content blocks.</p>
                        </div>`;
                    break;
            }

            const el = document.createElement('div');
            el.className = 'block-card';
            el.id = blockId;
            el.setAttribute('role', 'listitem');

            const blockDef = BLOCK_TYPES.find(bt => bt.key === blockType);

            el.innerHTML = `
                <input type="hidden" name="existing_parts[${partDbId}][blocks][${block.id}][block_type]" value="${blockType}">
                <input type="hidden" name="existing_parts[${partDbId}][blocks][${block.id}][sort_order]" value="${blockCount}">
                <header class="block-card-header d-flex align-items-center justify-content-between" onclick="toggleBlockCard('${blockId}', event)" role="button" tabindex="0" aria-expanded="true">
                    <div class="d-flex align-items-center" style="gap:8px;">
                        <span aria-hidden="true"><i class="${blockDef.icon}"></i></span>
                        <span>${blockDef.label}</span>
                    </div>
                    <div class="d-flex align-items-center" style="gap:8px;">
                        <span class="part-chevron" id="bchev-${blockId}" aria-hidden="true"><i class="ti-angle-down"></i></span>
                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeBlock('${blockId}', '${partId}', event)" aria-label="Remove ${blockDef.label} block">Remove</button>
                    </div>
                </header>
                <div class="card-body-collapse" id="bcollapse-${blockId}">
                    <div class="block-card-body">${bodyHtml}</div>
                </div>
            `;

            container.appendChild(el);
            updatePartBlockCount(partId);
            updateBlockSortOrders(partId);
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML.replace(/"/g, '&quot;');
        }

        function addPart(ln) {
            partCounter++;
            const partId = `new_part_${partCounter}`;

            const pillsHtml = PART_TYPES.map(t => `
                <input type="radio" class="btn-check" name="new_parts[${partId}][part_key]" id="pt-${partId}-${t.key}" value="${t.key}" onchange="updatePartTypeLabel('${partId}', '${t.key}', '${t.label}'); updatePartTypeButtonsState('${partId}');">
                <label class="btn btn-outline-secondary btn-sm" id="lbl-${partId}-${t.key}" for="pt-${partId}-${t.key}">${t.label}</label>
            `).join('');

            const blockButtonsHtml = BLOCK_TYPES.map(bt => `
                <button type="button" class="add-block-btn" onclick="addBlock('${partId}','${bt.key}')" aria-label="Add ${bt.label} block">
                    <i class="${bt.icon}" aria-hidden="true"></i> ${bt.label}
                </button>
            `).join('');

            const el = document.createElement('div');
            el.className = 'part-card';
            el.id = partId;
            el.setAttribute('role', 'listitem');
            el.setAttribute('aria-labelledby', `pname-${partId}`);

            el.innerHTML = `
                <header class="part-card-header d-flex align-items-center justify-content-between" onclick="togglePartCard('${partId}', event)" role="button" tabindex="0" aria-expanded="true">
                    <div class="d-flex align-items-center flex-wrap" style="gap:8px;">
                        <span class="badge-soft secondary" id="ptag-${partId}">Unset</span>
                        <span class="font-weight-bold" id="pname-${partId}">Section ${partCounter}</span>
                        <span class="part-block-count" id="pbc-${partId}" aria-label="0 blocks">0 blocks</span>
                    </div>
                    <div class="d-flex align-items-center" style="gap:8px;">
                        <span class="part-chevron" id="pchev-${partId}" aria-hidden="true"><i class="ti-angle-down"></i></span>
                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="removePart('${partId}', event)" aria-label="Remove section">Remove</button>
                    </div>
                </header>
                <div class="card-body-collapse" id="pcollapse-${partId}">
                    <div class="part-card-body">
                        <fieldset class="mb-4">
                            <legend class="form-label">Section Type <span class="text-danger" aria-label="required">*</span></legend>
                            <div class="part-type-pills">${pillsHtml}</div>
                        </fieldset>
                        <header class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                            <h5 class="section-mini-title mb-0">Content Blocks</h5>
                            <nav class="blocks-toolbar" aria-label="Add content blocks">
                                ${blockButtonsHtml}
                            </nav>
                        </header>
                        <div id="blocks-${partId}" role="list" aria-label="Content blocks for this section"></div>
                    </div>
                </div>
            `;

            document.getElementById('parts-1').appendChild(el);
            updatePartBlockCount(partId);
            updatePartTypeButtonsState();
            setTimeout(() => el.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            }), 60);
        }

        function addBlock(partId, blockType) {
            blockCounter++;
            const blockId = `new_block_${blockCounter}`;
            const container = document.getElementById('blocks-' + partId);
            const blockCount = container.children.length;

            let contentFieldName, typeFieldName, sortOrderName;

            if (partId.startsWith('existing_part_')) {
                const partDbId = partId.replace('existing_part_', '');
                contentFieldName = `existing_parts[${partDbId}][new_blocks][${blockId}][content]`;
                typeFieldName = `existing_parts[${partDbId}][new_blocks][${blockId}][block_type]`;
            } else {
                contentFieldName = `new_parts[${partId}][blocks][${blockId}][content]`;
                typeFieldName = `new_parts[${partId}][blocks][${blockId}][block_type]`;
            }

            let bodyHtml = '';

            switch (blockType) {
                case 'heading':
                    bodyHtml = `
                        <div class="mb-3">
                            <label for="content-${blockId}" class="form-label">Heading Text</label>
                            <textarea id="content-${blockId}" name="${contentFieldName}" class="form-control content-textarea" placeholder="Enter heading text..."></textarea>
                        </div>`;
                    break;
                case 'subheading':
                    bodyHtml = `
                        <div class="mb-3">
                            <label for="content-${blockId}" class="form-label">Subheading Text</label>
                            <textarea id="content-${blockId}" name="${contentFieldName}" class="form-control content-textarea" placeholder="Enter subheading text..."></textarea>
                        </div>`;
                    break;
                case 'paragraph':
                    bodyHtml = `
                        <div class="mb-3">
                            <label for="content-${blockId}" class="form-label">Content</label>
                            <textarea id="content-${blockId}" name="${contentFieldName}" class="form-control content-textarea" placeholder="Write the teaching content or message notes here..."></textarea>
                        </div>`;
                    break;
                case 'quote':
                    bodyHtml = `
                        <div class="mb-3">
                            <label for="content-${blockId}" class="form-label">Quote</label>
                            <textarea id="content-${blockId}" name="${contentFieldName}" class="form-control content-textarea" placeholder="Enter the quote here..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="reference-${blockId}" class="form-label">Reference <span class="text-optional">— optional</span></label>
                            <input type="text" id="reference-${blockId}" name="${contentFieldName.replace('[content]', '[reference]')}" class="form-control" placeholder="e.g. John Piper, Desiring God">
                        </div>`;
                    break;
                case 'scripture':
                    bodyHtml = `
                        <div class="mb-3">
                            <label for="content-${blockId}" class="form-label">Scripture Text</label>
                            <textarea id="content-${blockId}" name="${contentFieldName}" class="form-control content-textarea" placeholder="Enter the scripture passage..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="reference-${blockId}" class="form-label">Scripture Reference <span class="text-optional">— optional</span></label>
                            <input type="text" id="reference-${blockId}" name="${contentFieldName.replace('[content]', '[reference]')}" class="form-control" placeholder="e.g. John 3:16">
                        </div>`;
                    break;
                case 'question':
                    bodyHtml = `
                        <div class="mb-3">
                            <label for="content-${blockId}" class="form-label">Question</label>
                            <textarea id="content-${blockId}" name="${contentFieldName}" class="form-control content-textarea" placeholder="Enter the discussion or reflection question..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="reference-${blockId}" class="form-label">Reference <span class="text-optional">— optional</span></label>
                            <input type="text" id="reference-${blockId}" name="${contentFieldName.replace('[content]', '[reference]')}" class="form-control" placeholder="e.g. Related scripture or source">
                        </div>`;
                    break;
                case 'prayer':
                    bodyHtml = `
                        <div class="mb-3">
                            <label for="content-${blockId}" class="form-label">Prayer</label>
                            <textarea id="content-${blockId}" name="${contentFieldName}" class="form-control content-textarea" placeholder="Enter the prayer text..."></textarea>
                        </div>`;
                    break;
                case 'list':
                    bodyHtml = `
                        <div class="mb-3">
                            <label for="content-${blockId}" class="form-label">List Items</label>
                            <textarea id="content-${blockId}" name="${contentFieldName}" class="form-control content-textarea" placeholder="Enter list items, one per line..."></textarea>
                            <small class="text-muted">Enter each item on a new line</small>
                        </div>`;
                    break;
                case 'divider':
                    bodyHtml = `
                        <div class="mb-3">
                            <input type="hidden" name="${contentFieldName}" value="">
                            <p class="text-muted mb-0">A visual divider will be displayed between content blocks.</p>
                        </div>`;
                    break;
            }

            const el = document.createElement('div');
            el.className = 'block-card';
            el.id = blockId;
            el.setAttribute('role', 'listitem');

            const blockDef = BLOCK_TYPES.find(bt => bt.key === blockType);

            el.innerHTML = `
                <input type="hidden" name="${typeFieldName}" value="${blockType}">
                <input type="hidden" name="${typeFieldName.replace('[block_type]', '[sort_order]')}" value="${blockCount}">
                <header class="block-card-header d-flex align-items-center justify-content-between" onclick="toggleBlockCard('${blockId}', event)" role="button" tabindex="0" aria-expanded="true">
                    <div class="d-flex align-items-center" style="gap:8px;">
                        <span aria-hidden="true"><i class="${blockDef.icon}"></i></span>
                        <span>${blockDef.label}</span>
                    </div>
                    <div class="d-flex align-items-center" style="gap:8px;">
                        <span class="part-chevron" id="bchev-${blockId}" aria-hidden="true"><i class="ti-angle-down"></i></span>
                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeBlock('${blockId}', '${partId}', event)" aria-label="Remove ${blockDef.label} block">Remove</button>
                    </div>
                </header>
                <div class="card-body-collapse" id="bcollapse-${blockId}">
                    <div class="block-card-body">${bodyHtml}</div>
                </div>
            `;

            container.appendChild(el);
            updatePartBlockCount(partId);
            updateBlockSortOrders(partId);
        }

        function restoreParts(parts) {
            Object.values(parts || {}).forEach(part => {
                addPart(1);
                const partId = `new_part_${partCounter}`;
                const type = document.getElementById(`pt-${partId}-${part.part_key}`);
                if (type) {
                    type.checked = true;
                    type.dispatchEvent(new Event('change'));
                }
                restoreBlocks(partId, part.blocks);
            });
        }
    </script>
@endpush
