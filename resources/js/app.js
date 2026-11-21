import './bootstrap';
import '@tabler/core/dist/js/tabler.esm.js';

import jQuery from 'jquery';
window.$ = jQuery;
window.jQuery = jQuery;


import DataTable from 'datatables.net-dt';
window.DataTable = DataTable;

import Swal from 'sweetalert2';
window.Swal = Swal;

import { ajaxGet,ajaxPost } from './helpers/ajaxHelper.js';
window.ajaxGet = ajaxGet;
window.ajaxPost = ajaxPost;

import './helpers/choicesHelper.js';
import './helpers/quillHelper.js';
