import axios from "axios";

window.UserModule = {
    currentPage: 1,

    list: async function(resetPage = false) {
        if (resetPage) {
            this.currentPage = 1;
        }
        try {
            const search = $('#search').val() || '';
            const limit = $('#limit').val() || 10;
            const page = this.currentPage;

            const response = await axios.get("/master/users/list", {
                params: { search, limit, page }
            });
            $("#main_table").html(response.data);
        } catch (error) {
            console.error("Error loading user list:", error);
            this.showError('Gagal memuat data pengguna');
        }
    },

    changePage: function(page) {
        this.currentPage = page;
        this.list();
    },

    create: async function() {
        try {
            Swal.fire({
                title: "Loading...",
                html: 'Mohon tunggu!',
                timerProgressBar: false,
                didOpen: () => {
                    Swal.showLoading();
                },
            });

            const response = await axios.get("/master/users/create");

            $("#modal-title-lg").html('Tambah Pengguna');
            $("#modal-body-lg").html(response.data);

            const trigger = document.getElementById('modal-lg-show-trigger');
            if (trigger) {
                trigger.click();
            }

            this.bindRoleChangeEvent();
            this.store();
            Swal.close();
        } catch (error) {
            console.error("Error loading create form:", error);
            Swal.close();
            this.showAxiosError(error);
        }
    },

    store: function() {
        const form = document.getElementById('createform');
        if (!form) return;

        $(form).off('submit').on('submit', async (e) => {
            e.preventDefault();
            this.clearErrors();

            try {
                const formData = new FormData(form);
                const isActiveCheckbox = document.getElementById('is_active');
                if (isActiveCheckbox) {
                    formData.append('is_active', isActiveCheckbox.checked ? 1 : 0);
                }

                const response = await axios.post("/master/users", formData);

                if (response.data.success) {
                    Swal.fire({
                        icon: "success",
                        title: "Berhasil",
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
                console.error("Error storing user:", error);
                this.handleAxiosError(error);
            }
        });
    },

    edit: async function(id) {
        try {
            Swal.fire({
                title: "Loading...",
                html: 'Mohon tunggu!',
                timerProgressBar: false,
                didOpen: () => {
                    Swal.showLoading();
                },
            });

            const response = await axios.get(`/master/users/${id}/edit`);

            $("#modal-title-lg").html('Edit Pengguna');
            $("#modal-body-lg").html(response.data);

            const trigger = document.getElementById('modal-lg-show-trigger');
            if (trigger) {
                trigger.click();
            }

            this.bindRoleChangeEvent();
            this.update(id);
            Swal.close();
        } catch (error) {
            console.error("Error loading edit form:", error);
            Swal.close();
            this.showAxiosError(error);
        }
    },

    update: function(id) {
        const form = document.getElementById('updateform');
        if (!form) return;

        $(form).off('submit').on('submit', async (e) => {
            e.preventDefault();
            this.clearErrors();

            try {
                const formData = new FormData(form);
                formData.append('_method', 'PUT');
                const isActiveCheckbox = document.getElementById('is_active');
                if (isActiveCheckbox) {
                    formData.append('is_active', isActiveCheckbox.checked ? 1 : 0);
                }

                const response = await axios.post(`/master/users/${id}`, formData);

                if (response.data.success) {
                    Swal.fire({
                        icon: "success",
                        title: "Berhasil",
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
                console.error("Error updating user:", error);
                this.handleAxiosError(error);
            }
        });
    },

    destroy: async function(id) {
        try {
            const result = await Swal.fire({
                title: "Apakah Anda yakin?",
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Ya, hapus!",
                cancelButtonText: "Batal",
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
            });

            if (result.isConfirmed) {
                const response = await axios.delete(`/master/users/${id}`);

                if (response.data.success) {
                    Swal.fire({
                        icon: "success",
                        title: "Berhasil",
                        text: response.data.success,
                        timer: 1000,
                    });
                    this.list();
                } else {
                    this.showError(response.data.error || 'Gagal menghapus data');
                }
            }
        } catch (error) {
            console.error("Error deleting user:", error);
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
            for (const [key, messages] of Object.entries(response.data.errors)) {
                const errorElement = document.getElementById(`err_${key}`);
                if (errorElement) {
                    errorElement.textContent = Array.isArray(messages) ? messages[0] : messages;
                }
            }
            Swal.fire({
                icon: "error",
                title: 'Error',
                text: 'Silakan periksa kembali form input Anda.',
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
        let errorMessage = 'Terjadi kesalahan sistem';
        if (error.response?.data?.message) {
            errorMessage = error.response.data.message;
        } else if (error.message) {
            errorMessage = error.message;
        }
        this.showError(errorMessage);
    },

    bindRoleChangeEvent: function() {
        const roleSelect = document.getElementById('role_id');
        if (!roleSelect) return;

        $(roleSelect).off('change').on('change', async (e) => {
            const roleId = e.target.value;
            if (!roleId) {
                $('input[name="usermenu[]"]').prop('checked', false);
                return;
            }

            try {
                Swal.fire({
                    title: "Loading...",
                    html: 'Mohon tunggu!',
                    timerProgressBar: false,
                    didOpen: () => {
                        Swal.showLoading();
                    },
                });

                const response = await axios.get(`/master/roles/${roleId}/menus`);
                Swal.close();

                if (response.data.success) {
                    const roleMenuIds = response.data.data;
                    $('input[name="usermenu[]"]').prop('checked', false);
                    roleMenuIds.forEach(menuId => {
                        const checkbox = document.getElementById(`menu_${menuId}`);
                        if (checkbox) {
                            checkbox.checked = true;
                        }
                    });
                }
            } catch (error) {
                console.error("Error fetching role menus:", error);
                Swal.close();
                this.showAxiosError(error);
            }
        });
    },

    closeModal: function() {
        const closeBtn = document.querySelector('#modal-dialog-lg .btn-close');
        if (closeBtn) {
            closeBtn.click();
        }
    }
};
