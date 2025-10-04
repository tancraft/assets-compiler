export class Sidebar {
  constructor(sidebarId, toggleBtnId) {
    this.sidebar = document.getElementById(sidebarId);
    this.toggleBtn = document.getElementById(toggleBtnId);
    this.dropdowns = [];

    this.links = this.sidebar.querySelectorAll('li > a');

    // Event toggle principal
    this.toggleBtn.addEventListener('click', () => this.toggle());

    // Event pour gérer le "active" sur les liens
    this.links.forEach(link => {
      link.addEventListener('click', e => this.setActiveLink(e, link));
    });
  }

  registerDropdown(dropdownInstance) {
    this.dropdowns.push(dropdownInstance);
  }

  toggle() {
    this.sidebar.classList.toggle('close');
    this.toggleBtn.classList.toggle('rotate');

    // Fermer tous les dropdowns si on ferme la sidebar
    if (this.sidebar.classList.contains('close')) {
      this.dropdowns.forEach(d => d.close());
    }
  }

  closeAllSubMenus() {
    this.dropdowns.forEach(d => d.close());
  }

  setActiveLink(e, link) {
    e.stopPropagation();
    this.sidebar.querySelectorAll('li.active').forEach(li => li.classList.remove('active'));
    link.parentElement.classList.add('active');
  }
}

