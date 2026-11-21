<form action="{{ $action }}" method="POST" class="delete-form">
    @csrf
    @method('DELETE')

    <button type="button"
        class="btn btn-danger"
        onclick="this.nextElementSibling.showModal()">
        Delete
    </button>

    <dialog class="delete-dialog">
        <div class="delete-modal-content">

            <button type="button"
                class="delete-modal-close"
                aria-label="Close"
                onclick="this.closest('dialog').close()">
                &times;
            </button>

            <h2>Confirm Deletion</h2>

            <p>
                Are you sure you want to delete this record?
                This action cannot be undone.
            </p>

            <div class="delete-modal-actions">
                <button type="button"
                    class="btn btn-secondary"
                    onclick="this.closest('dialog').close()">
                    Cancel
                </button>

                <button type="submit" class="btn btn-danger">
                    Yes, Delete
                </button>
            </div>

        </div>
    </dialog>
</form>