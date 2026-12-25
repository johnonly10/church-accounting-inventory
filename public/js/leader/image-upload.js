// Choose, check and preview one picture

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

    // The edit page of an image also shows the path of the picture it has now.
    const currentPath = document.getElementById('currentPath');
    const chooseText = uploadBtnText.dataset.chooseText || 'Choose Image File';

    const allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    const allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    const maxBytes = 2 * 1024 * 1024;

    function swalError(message, title) {
        if (window.SwalKit && typeof window.SwalKit.error === "function") {
            window.SwalKit.error(message, {
                title: title || "Upload Error"
            });
            return;
        }
        alert(message);
    }

    function hidePreview() {
        emptyState.classList.remove('d-none');
        imagePreview.classList.add('d-none');
        if (!currentPath?.textContent) imageDetails.classList.add('d-none');
        previewImg.src = '';
    }

    function resetFileUI() {
        imageInput.value = '';
        uploadBtnText.textContent = chooseText;
        uploadBtn.classList.remove('btn-primary');
        uploadBtn.classList.add('btn-outline-primary');
        if (!currentPath) hidePreview();
        fileName.textContent = '';
        fileSize.textContent = '';
        fileDimensions.textContent = '';
    }

    imageInput.addEventListener('click', function() {
        this.value = null;
    });

    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;

        const ext = (file.name.split('.').pop() || '').toLowerCase();
        const isAllowedType = (file.type && allowedMimeTypes.includes(file.type)) || (!file.type &&
            allowedExt.includes(ext)) || allowedExt.includes(ext);

        if (!isAllowedType) {
            resetFileUI();
            swalError('Invalid file type. Please upload only JPG, PNG, GIF, or WEBP.',
                'Invalid File Type');
            return;
        }

        if (file.size > maxBytes) {
            resetFileUI();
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
        };
        reader.readAsDataURL(file);
    });

    removeImageBtn.addEventListener('click', function() {
        resetFileUI();
        hidePreview();
    });

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
    }
});
