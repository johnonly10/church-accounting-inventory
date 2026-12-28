// Picture of an event: choose, check, preview and remove

document.addEventListener('DOMContentLoaded', function() {
    const imageInput = document.getElementById('imageInput');
    const uploadBtn = document.getElementById('uploadBtn');
    const uploadBtnText = document.getElementById('uploadBtnText');
    const emptyState = document.getElementById('emptyState');
    const imagePreview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    const removeImageBtn = document.getElementById('removeImageBtn');
    const imageDetails = document.getElementById('imageDetails');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    const fileDimensions = document.getElementById('fileDimensions');
    const removeImageInput = document.getElementById('removeImageInput');

    const allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
    const allowedExt = ['jpg', 'jpeg', 'png', 'gif'];
    const maxBytes = 2 * 1024 * 1024;

    // Set by the edit page
    const { url: existingImageUrl = null, name: existingImageName = '' } = window.eventImage || {};
    const hasExisting = !!existingImageUrl;

    function swalError(message, title = "Upload Error") {
        if (window.SwalKit && typeof window.SwalKit.error === "function") {
            window.SwalKit.error(message, {
                title
            });
            return;
        }

        if (window.Swal && typeof window.Swal.fire === "function") {
            Swal.fire({
                icon: "error",
                title,
                text: message,
                confirmButtonText: "Okay",
                allowOutsideClick: false,
            });
        }
    }

    function setRequiredIfNeeded() {
        const removedExisting = removeImageInput?.value === "1";
        const hasNewFile = imageInput.files && imageInput.files.length > 0;

        if ((!hasExisting && !hasNewFile) || (removedExisting && !hasNewFile)) {
            imageInput.setAttribute('required', 'required');
        } else {
            imageInput.removeAttribute('required');
        }
    }

    function showPreviewFromUrl(url, nameForUi = '') {
        previewImg.src = url;
        emptyState.classList.add('d-none');
        imagePreview.classList.remove('d-none');
        imageDetails.classList.remove('d-none');

        if (nameForUi) fileName.textContent = nameForUi;
        fileSize.textContent = hasExisting ? '—' : '';

        const img = new Image();
        img.onload = function() {
            fileDimensions.textContent = `${this.width} × ${this.height} px`;
        };
        img.src = url;
    }

    function resetFileUI(options = {}) {
        const keepExisting = options.keepExisting === true;

        imageInput.value = '';
        uploadBtnText.textContent = keepExisting && existingImageName ? existingImageName :
            'Choose Image File';
        uploadBtn.classList.remove('btn-primary');
        uploadBtn.classList.add('btn-outline-primary');

        previewImg.src = '';
        fileName.textContent = '';
        fileSize.textContent = '';
        fileDimensions.textContent = '';

        if (keepExisting && hasExisting && removeImageInput?.value !== "1") {
            showPreviewFromUrl(existingImageUrl, existingImageName || 'Current Image');
        } else {
            emptyState.classList.remove('d-none');
            imagePreview.classList.add('d-none');
            imageDetails.classList.add('d-none');
        }

        setRequiredIfNeeded();
    }

    if (hasExisting) {
        if (removeImageInput) removeImageInput.value = "0";
        uploadBtnText.textContent = existingImageName || 'Current Image';
        showPreviewFromUrl(existingImageUrl, existingImageName || 'Current Image');
    }

    setRequiredIfNeeded();

    imageInput.addEventListener('click', function() {
        this.value = null;
    });

    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) {
            setRequiredIfNeeded();
            return;
        }

        if (removeImageInput) removeImageInput.value = "0";

        const ext = (file.name.split('.').pop() || '').toLowerCase();
        const isAllowedType = (file.type && allowedMimeTypes.includes(file.type)) || (!file.type &&
            allowedExt.includes(ext)) || allowedExt.includes(ext);

        if (!isAllowedType) {
            resetFileUI({
                keepExisting: hasExisting
            });
            swalError('Invalid file type. Please upload only JPEG, PNG, JPG, or GIF.',
                'Invalid File Type');
            return;
        }

        if (file.size > maxBytes) {
            resetFileUI({
                keepExisting: hasExisting
            });
            swalError(`File size exceeded 2MB. Your file is ${formatFileSize(file.size)}.`,
                'File Too Large');
            return;
        }

        uploadBtnText.textContent = file.name;
        uploadBtn.classList.remove('btn-outline-primary');
        uploadBtn.classList.add('btn-primary');

        const reader = new FileReader();
        reader.onload = function(event) {
            previewImg.src = event.target.result;
            emptyState.classList.add('d-none');
            imagePreview.classList.remove('d-none');
            imageDetails.classList.remove('d-none');
            fileName.textContent = file.name;
            fileSize.textContent = formatFileSize(file.size);

            const img = new Image();
            img.onload = function() {
                fileDimensions.textContent = `${this.width} × ${this.height} px`;
            };
            img.src = event.target.result;

            setRequiredIfNeeded();
        };
        reader.readAsDataURL(file);
    });

    removeImageBtn.addEventListener('click', function() {
        if (removeImageInput) removeImageInput.value = "1";
        resetFileUI({
            keepExisting: false
        });
    });

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
    }
});
