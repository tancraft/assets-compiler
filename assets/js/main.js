import { Sidebar } from './components/sidebar.js';
import { Dropdown } from './components/dropdown.js';

// Initialisation
document.addEventListener('DOMContentLoaded', () => {
  const sidebar = new Sidebar('sidebar', 'toggle-btn');
  const dropdownBtns = document.querySelectorAll('.dropdown-btn');
  dropdownBtns.forEach(btn => new Dropdown(btn, sidebar));
});
