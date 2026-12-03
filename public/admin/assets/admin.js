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
