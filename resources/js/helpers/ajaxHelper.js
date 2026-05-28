import axios from 'axios';

// Ensure Axios uses the CSRF token from the meta tag
const token = document.head.querySelector('meta[name="csrf-token"]');
if (token) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
}

export const ajaxGet = async (url, params = {}) => {
    try {
        const response = await axios.get(url, { params });
        return response.data;
    } catch (error) {
        handleError(error);
        throw error;
    }
}

export const ajaxPost = async (url, data = {}) => {
    try {
        const response = await axios.post(url, data);
        return response.data;
    } catch (error) {
        handleError(error);
        throw error;
    }
}

const handleError = (error) => {
    let message = 'An unexpected error occurred.';
    if (error.response && error.response.data && error.response.data.message) {
        message = error.response.data.message;
    }
    
    if (window.Swal) {
        window.Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: message,
        });
    } else {
        console.error(message);
    }
}
