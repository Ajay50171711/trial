const $ = (sel) => document.querySelector(sel);
const tbody = $('#tbody');
const form = $('#contact-form');
const alertBox = $('#alert');
const idInput = $('#contact-id');
const nameInput = $('#name');
const emailInput = $('#email');
const phoneInput = $('#phone');
const searchInput = $('#search');
const resetBtn = $('#reset-btn');


function showAlert(message, type = 'success') {
alertBox.textContent = message;
alertBox.className = `alert ${type}`;
alertBox.hidden = false;
setTimeout(() => (alertBox.hidden = true), 250)
}