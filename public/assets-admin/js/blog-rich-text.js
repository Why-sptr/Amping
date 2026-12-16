$(function () {
    const editor = document.getElementById('blog-content-editor');
    const contentField = document.getElementById('content');

    if (!editor || !contentField) {
        return;
    }

    const form = editor.closest('form');
    const toolbar = editor.previousElementSibling;
    const syncContent = () => {
        contentField.value = editor.innerHTML;
    };

    toolbar.addEventListener('mousedown', function (event) {
        if (event.target.closest('button')) {
            event.preventDefault();
        }
    });

    toolbar.addEventListener('click', function (event) {
        const button = event.target.closest('button[data-command]');
        if (!button) {
            return;
        }

        editor.focus();
        const command = button.dataset.command;
        let value = button.dataset.value || null;

        if (command === 'createLink') {
            value = window.prompt('Enter the link URL:');
            if (!value) {
                return;
            }
        }

        document.execCommand(command, false, value);
        syncContent();
    });

    editor.addEventListener('input', syncContent);
    form.addEventListener('submit', syncContent);
    syncContent();
});
