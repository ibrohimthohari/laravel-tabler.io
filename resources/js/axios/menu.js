import axios from "axios";

window.MenuModule = {
    currentPage: 1,

    list: async function(resetPage = false) {
        if (resetPage) {
            this.currentPage = 1;
        }
        try {
            const search = $('#search').val() || '';
            const limit = $('#limit').val() || 10;
            const page = this.currentPage;

            const response = await axios.get("/master/menu/list",{
                params: { search, limit, page }
            });
            $("#main_table").html(response.data);
        } catch (error) {
            console.error("Error loading menu list:",error);
            this.showError('Failed to load menu data');
        }
    },

    changePage: function(page) {
        this.currentPage = page;
        this.list();
    },

    create: async function(parentId = null) {
        try {
            Swal.fire({
                title: "Loading...",
                html: 'Mohon tunggu!',
                timerProgressBar: false,
                didOpen: () => {
                    Swal.showLoading();
                },
            });

            const response = await axios.get("/master/menu/create", {
                params: { parent_id: parentId }
            });

            $("#modal-title-lg").html('Tambah Menu');
            $("#modal-body-lg").html(response.data);

            const trigger = document.getElementById('modal-lg-show-trigger');
            if (trigger) {
                trigger.click();
            }

            this.store();

            Swal.close();

        } catch (error) {
            console.error("Error loading create form:",error);
            Swal.close();
            this.showAxiosError(error);
        }
    },

    store: function() {
        const form = document.getElementById('createform');
        if (!form) return;

        $(form).off('submit').on('submit',async (e) => {
            e.preventDefault();
            this.clearErrors();

            try {
                const formData = new FormData(form);
                formData.append('active',document.getElementById('active').checked ? 1 : 0);
                formData.append('visible',document.getElementById('visible').checked ? 1 : 0);

                const response = await axios.post("/master/menu",formData);

                if (response.data.success) {
                    Swal.fire({
                        icon: "success",
                        title: "Success",
                        text: response.data.success,
                        timer: 1000,
                        confirmButtonText: "OK",
                    }).then(() => {
                        this.list();
                        this.closeModal();
                        form.reset();
                    });
                } else {
                    this.handleResponseErrors(response);
                }

            } catch (error) {
                console.error("Error storing menu:",error);
                this.handleAxiosError(error);
            }
        });
    },

    edit: async function(id) {
        try {
            Swal.fire({
                title: "Loading...",
                html: "Mohon tunggu!",
                timerProgressBar: false,
                didOpen: () => {
                    Swal.showLoading();
                },
            });

            const response = await axios.get(`/master/menu/${id}/edit`);

            $("#modal-title-lg").html("Edit Menu");
            $("#modal-body-lg").html(response.data);

            const trigger = document.getElementById('modal-lg-show-trigger');
            if (trigger) {
                trigger.click();
            }

            this.update(id);

            Swal.close();

        } catch (error) {
            console.error("Error loading edit form:",error);
            Swal.close();
            this.showAxiosError(error);
        }
    },

    update: function(id) {
        const form = document.getElementById('updateform');
        if (!form) return;

        $(form).off('submit').on('submit',async (e) => {
            e.preventDefault();
            this.clearErrors();

            try {
                const formData = new FormData(form);
                formData.append('_method','PUT');
                formData.append('active',document.getElementById('active').checked ? 1 : 0);
                formData.append('visible',document.getElementById('visible').checked ? 1 : 0);

                const response = await axios.post(`/master/menu/${id}`,formData);

                if (response.data.success) {
                    Swal.fire({
                        icon: "success",
                        title: "Success",
                        text: response.data.success,
                        timer: 1000,
                        confirmButtonText: "OK",
                    }).then(() => {
                        this.list();
                        this.closeModal();
                    });
                } else {
                    this.handleResponseErrors(response);
                }

            } catch (error) {
                console.error("Error updating menu:",error);
                this.handleAxiosError(error);
            }
        });
    },

    destroy: async function(id) {
        try {
            const result = await Swal.fire({
                title: "Are you sure?",
                text: "This action cannot be undone",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Delete",
                cancelButtonText: "Cancel",
            });

            if (result.isConfirmed) {
                const response = await axios.delete(`/master/menu/${id}`);

                if (response.data.success) {
                    Swal.fire({
                        icon: "success",
                        title: "Success Deleted",
                        text: response.data.success,
                        timer: 1000,
                    });
                    this.list();
                } else {
                    this.showError(response.data.error);
                }
            }

        } catch (error) {
            console.error("Error deleting menu:",error);
            this.showAxiosError(error);
        }
    },

    clearErrors: function() {
        document.querySelectorAll('.err_notif').forEach(el => {
            el.textContent = '';
        });
    },

    handleResponseErrors: function(response) {
        if (response.data.errors) {
            for (const [key,messages] of Object.entries(response.data.errors)) {
                const errorElement = document.getElementById(`err_${key}`);
                if (errorElement) {
                    errorElement.textContent = Array.isArray(messages) ? messages[0] : messages;
                }
            }

            Swal.fire({
                icon: "error",
                title: 'Error',
                text: 'Please check the form for errors.',
                confirmButtonText: "OK",
            });
        } else if (response.data.error) {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: response.data.error,
                confirmButtonText: "OK",
            });
        }
    },

    handleAxiosError: function(error) {
        if (error.response?.data?.errors) {
            this.handleResponseErrors(error.response);
        } else if (error.response?.data?.error) {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: error.response.data.error,
                confirmButtonText: "OK",
            });
        } else {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "Terjadi kesalahan sistem",
                confirmButtonText: "OK",
            });
        }
    },

    showError: function(message) {
        Swal.fire({
            icon: "error",
            title: "Error",
            text: message,
            confirmButtonText: "OK",
        });
    },

    showAxiosError: function(error) {
        let errorMessage = 'An error occurred';

        if (error.response?.data?.message) {
            errorMessage = error.response.data.message;
        } else if (error.message) {
            errorMessage = error.message;
        }

        this.showError(errorMessage);
    },

    closeModal: function() {
        const closeBtn = document.querySelector('#modal-dialog-lg .btn-close');
        if (closeBtn) {
            closeBtn.click();
        }
    }
};

document.addEventListener('DOMContentLoaded',function() {
    console.log('MenuModule initialized');
});
