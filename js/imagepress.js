const ajax = (action, data) => fetch(ipAjaxVar.ajaxurl, {
    method: 'POST',
    credentials: 'same-origin',
    body: new URLSearchParams({ action, nonce: ipAjaxVar.nonce, ...data }),
});

// Drag & drop uploader
const dropContainer = document.getElementById('dropContainer');

if (dropContainer) {
    ['dragover', 'dragenter'].forEach((type) => dropContainer.addEventListener(type, (event) => event.preventDefault()));
    dropContainer.addEventListener('drop', (event) => {
        event.preventDefault();
        document.getElementById('imagepress_image_file').files = event.dataTransfer.files;
    });
}

document.getElementById('imagepress_upload_image_form')?.addEventListener('submit', () => {
    const submit = document.getElementById('imagepress_submit');

    if (submit) {
        submit.disabled = true;
    }

    const status = document.getElementById('ipload');

    if (status) {
        status.textContent = 'Uploading...';
    }
});

// Author tools (image editor)
const editor = document.querySelector('.ip-editor');

document.getElementById('ip-editor-open')?.addEventListener('click', (event) => {
    event.preventDefault();
    editor?.classList.toggle('active');
});

document.getElementById('ip-editor-delete-image')?.addEventListener('click', async (event) => {
    const button = event.currentTarget;

    event.preventDefault();

    if (!confirm(ipAjaxVar.swal_confirm_operation)) {
        return;
    }

    const response = await ajax('ip_delete_post', { id: button.dataset.imageId });

    if (response.ok) {
        location.href = button.dataset.redirect;
    } else {
        alert(ipAjaxVar.processing_error);
    }
});

// Upload limit notice
const uploader = document.querySelector('.ip-uploader');

if (uploader) {
    const uploads = Number(uploader.dataset.userUploads);
    const limit = Number(uploader.dataset.uploadLimit);

    if (limit && uploads >= limit) {
        uploader.replaceWith(Object.assign(document.createElement('p'), {
            className: 'message',
            role: 'status',
            textContent: `${ipAjaxVar.ip_global_upload_limit_message} (${uploads}/${limit})`,
        }));
    }
}

// Sort/range/category filters navigate to the selected URL
['sorter', 'ranger', 'taxxxer'].forEach((id) => {
    document.getElementById(id)?.addEventListener('change', (event) => {
        document.getElementById('ip-sorter-loader').textContent = '\u2026';
        location.href = event.target.value;
    });
});

if (document.getElementById('ip-sorter-primary')) {
    const params = new URLSearchParams(location.search);
    const query = `?${[...params].map(([key, value]) => `${key}=${value}`).join('&')}`;

    [['sort', 'sorter'], ['range', 'ranger'], ['t', 'taxxxer']].forEach(([param, id]) => {
        if (params.get(param)) {
            document.getElementById(id).value = query;
        }
    });
}
