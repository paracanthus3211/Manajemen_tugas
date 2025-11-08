<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">

            <!-- Header -->
            <div class="modal-header bg-gradient bg-primary text-white">
                <h5 class="modal-title fw-bold" id="exampleModalLabel">
                    🚪 Ready to Leave?
                </h5>
                <button class="btn-close btn-close-white" type="button" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <!-- Body -->
            <div class="modal-body text-center p-4">
                <h5 class="mb-3">Yakin mau Logout?</h5>
                <p class="text-muted">Kamu bisa login kembali kapan saja 😉</p>
            </div>

            <!-- Footer -->
            <div class="modal-footer justify-content-center border-0 pb-4">
                <button class="btn btn-outline-secondary px-4" type="button" data-dismiss="modal" aria-label="Close">
                    Batal
                </button>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger px-4 fw-bold">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
