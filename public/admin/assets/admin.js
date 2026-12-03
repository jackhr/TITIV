// This site's admin script.
// Forms with data-confirm="Question?" ask before submitting.
document.addEventListener('submit', function (event) {
    var form = event.target;
    var question = form.getAttribute('data-confirm');
    if (question && !window.confirm(question)) {
        event.preventDefault();
    }
});

// Photos screen: warn before a home page 1·2·3 click (which reloads the page) throws away unsaved
// position or description edits.
(function () {
    var dirty = false;
    document.addEventListener('input', function (event) {
        if (event.target.getAttribute('form') === 'photos-form') {
            dirty = true;
        }
    });
    document.addEventListener('submit', function (event) {
        if (dirty && event.target.classList.contains('home-slots') && !event.defaultPrevented
            && !window.confirm('You have unsaved changes to photo order or descriptions. Continue without saving them?')) {
            event.preventDefault();
        }
    });
})();

// Photo uploader (form.uploader): drag and drop or choose, preview the chosen photos, remove any
// before uploading, then upload with a progress bar. Without this script the form still works as a
// plain file upload.
function initUploaders() {
    document.querySelectorAll('form.uploader:not([data-ready])').forEach(function (form) {
        form.setAttribute('data-ready', '');
        var input = form.querySelector('.file-input');
        var zone = form.querySelector('.dropzone');
        var list = form.querySelector('.upload-list');
        var bar = form.querySelector('.upload-progress');
        var error = form.querySelector('.upload-error');
        var clear = form.querySelector('.upload-clear');
        var summary = form.querySelector('.upload-summary');
        var submit = form.querySelector('button[type=submit]');
        var maxBytes = parseInt(form.getAttribute('data-max-bytes'), 10) || 0;
        var types = (input.getAttribute('accept') || '').split(',');
        var files = [];   // {file, problem}
        input.removeAttribute('required');   // the script checks instead, with a clearer message

        function size(bytes) {
            return bytes >= 1048576 ? (bytes / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(bytes / 1024)) + ' KB';
        }
        function good() {
            return files.filter(function (item) { return !item.problem; });
        }
        function sync() {
            var transfer = new DataTransfer();
            good().forEach(function (item) { transfer.items.add(item.file); });
            input.files = transfer.files;
        }
        function render() {
            list.innerHTML = '';
            files.forEach(function (item, index) {
                var li = document.createElement('li');
                if (item.problem) { li.className = 'is-bad'; }
                var thumb;
                if (!item.problem) {
                    thumb = document.createElement('img');
                    thumb.alt = '';
                    var reader = new FileReader();
                    reader.onload = function () { thumb.src = reader.result; };
                    reader.readAsDataURL(item.file);
                } else {
                    thumb = document.createElement('span');
                    thumb.className = 'no-preview';
                }
                var name = document.createElement('span');
                name.className = 'name';
                name.textContent = item.file.name;
                name.title = item.file.name;
                var meta = document.createElement('span');
                meta.className = 'size';
                meta.textContent = size(item.file.size);
                var remove = document.createElement('button');
                remove.type = 'button';
                remove.className = 'remove';
                remove.title = 'Remove';
                remove.setAttribute('aria-label', 'Remove ' + item.file.name);
                remove.textContent = '×';
                remove.addEventListener('click', function () {
                    files.splice(index, 1);
                    update();
                });
                li.append(thumb, name, meta, remove);
                if (item.problem) {
                    var problem = document.createElement('span');
                    problem.className = 'problem';
                    problem.textContent = item.problem;
                    li.append(problem);
                }
                list.append(li);
            });
        }
        function update() {
            sync();
            render();
            var ok = good().length;
            var bad = files.length - ok;
            list.hidden = files.length === 0;
            clear.hidden = files.length === 0;
            submit.disabled = ok === 0 && files.length > 0;
            submit.textContent = ok > 0 ? 'Upload ' + ok + ' photo' + (ok === 1 ? '' : 's') : 'Upload';
            summary.textContent = bad > 0 ? bad + ' file' + (bad === 1 ? '' : 's') + ' will be skipped.' : '';
            error.hidden = true;
        }
        function add(fileList) {
            Array.prototype.forEach.call(fileList, function (file) {
                var duplicate = files.some(function (item) {
                    return item.file.name === file.name && item.file.size === file.size && item.file.lastModified === file.lastModified;
                });
                if (duplicate) { return; }
                var problem = '';
                if (types.indexOf(file.type) === -1) {
                    problem = 'Not a JPEG, PNG or WebP image';
                } else if (maxBytes && file.size > maxBytes) {
                    problem = 'Larger than ' + size(maxBytes);
                }
                files.push({ file: file, problem: problem });
            });
            update();
        }

        input.addEventListener('change', function () {
            if (input.files.length) { add(input.files); }
        });
        ['dragenter', 'dragover'].forEach(function (type) {
            zone.addEventListener(type, function (event) {
                event.preventDefault();
                zone.classList.add('is-dragging');
            });
        });
        ['dragleave', 'drop'].forEach(function (type) {
            zone.addEventListener(type, function (event) {
                event.preventDefault();
                zone.classList.remove('is-dragging');
            });
        });
        zone.addEventListener('drop', function (event) {
            if (event.dataTransfer && event.dataTransfer.files.length) { add(event.dataTransfer.files); }
        });
        clear.addEventListener('click', function () {
            files = [];
            update();
        });

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            if (good().length === 0) {
                error.textContent = 'Choose one or more photos to upload.';
                error.hidden = false;
                return;
            }
            var count = good().length;
            submit.disabled = true;
            clear.hidden = true;
            submit.textContent = 'Uploading ' + count + ' photo' + (count === 1 ? '' : 's') + '…';
            bar.hidden = false;
            var fill = bar.firstElementChild;
            fill.style.width = '0';

            var xhr = new XMLHttpRequest();
            xhr.open('POST', form.action);
            xhr.upload.addEventListener('progress', function (e) {
                if (e.lengthComputable) {
                    fill.style.width = Math.round(e.loaded / e.total * 100) + '%';
                    if (e.loaded === e.total) { summary.textContent = 'Resizing on the server…'; }
                }
            });
            xhr.addEventListener('load', function () {
                if (xhr.status >= 200 && xhr.status < 300 && /text\/html/.test(xhr.getResponseHeader('Content-Type') || '')) {
                    // The server redirected back to this screen with its messages: show that page.
                    var page = new DOMParser().parseFromString(xhr.responseText, 'text/html');
                    document.title = page.title;
                    document.body.replaceWith(page.body);
                    if (xhr.responseURL) { history.replaceState(null, '', xhr.responseURL); }
                    initUploaders();
                    window.scrollTo(0, 0);
                    return;
                }
                fail(xhr.status >= 400 && xhr.responseText.length < 500 ? xhr.responseText : 'The upload did not go through (error ' + xhr.status + '). Please try again.');
            });
            xhr.addEventListener('error', function () {
                fail('The upload did not go through. Check your connection and try again.');
            });
            xhr.send(new FormData(form));
        });

        function fail(message) {
            bar.hidden = true;
            summary.textContent = '';
            error.textContent = message;
            error.hidden = false;
            update();
            error.hidden = false;
        }
    });
}
initUploaders();
