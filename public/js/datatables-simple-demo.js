window.addEventListener('DOMContentLoaded', () => {
  const datatablesSimple = document.getElementById('datatablesSimple');
  if (datatablesSimple && window.simpleDatatables) {
    new window.simpleDatatables.DataTable(datatablesSimple);
  }
});
