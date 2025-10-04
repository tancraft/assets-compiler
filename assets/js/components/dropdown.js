export class Dropdown {
  constructor(button, sidebarInstance) {
    this.button = button;
    this.submenu = button.nextElementSibling;

    button.addEventListener('click', () => this.toggle());

    sidebarInstance.registerDropdown(this);
  }

  toggle() {
    if (!this.submenu.classList.contains('show')) {
      // Fermer les autres
      this.closeAllSiblings();
    }
    this.submenu.classList.toggle('show');
    this.button.classList.toggle('rotate');

    // Si sidebar fermée, on rouvre temporairement
    const sidebar = this.button.closest('#sidebar');
    const toggleBtn = document.getElementById('toggle-btn');
    if (sidebar.classList.contains('close')) {
      sidebar.classList.toggle('close');
      toggleBtn.classList.toggle('rotate');
    }
  }

  close() {
    this.submenu.classList.remove('show');
    this.button.classList.remove('rotate');
  }

  closeAllSiblings() {
    const siblings = Array.from(this.submenu.parentElement.parentElement.children)
      .filter(li => li.querySelector('.sub-menu') && li !== this.button.parentElement);
    siblings.forEach(li => {
      const sub = li.querySelector('.sub-menu');
      const btn = li.querySelector('.dropdown-btn');
      if (sub) sub.classList.remove('show');
      if (btn) btn.classList.remove('rotate');
    });
  }
}