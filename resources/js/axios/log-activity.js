import axios from "axios";

window.LogActivityModule = {
    currentPage: 1,

    list: async function(resetPage = false) {
        if (resetPage) {
            this.currentPage = 1;
        }
        try {
            const date_from = $('#date_from').val() || '';
            const date_to = $('#date_to').val() || '';
            const user_id = $('#user_id').val() || '';
            const activity = $('#activity').val() || '';
            const limit = 10; // Log activity has default limit of 10
            const page = this.currentPage;

            const response = await axios.get("/master/log-activity/list", {
                params: { date_from, date_to, user_id, activity, limit, page }
            });
            $("#main_table").html(response.data);
        } catch (error) {
            console.error("Error loading log activity list:", error);
            this.showError('Gagal memuat log aktivitas');
        }
    },

    changePage: function(page) {
        this.currentPage = page;
        this.list();
    },

    resetFilter: function() {
        $('#date_from').val('');
        $('#date_to').val('');
        $('#user_id').val('');
        $('#activity').val('');
        this.list(true);
    },

    showError: function(message) {
        Swal.fire({
            icon: "error",
            title: "Error",
            text: message,
            confirmButtonText: "OK",
        });
    }
};
