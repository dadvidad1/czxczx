const toggleBtn = document.getElementById('toggleSidebar');
const sidebar = document.getElementById('sidebar');
// No need for content manipulation on mobile

toggleBtn?.addEventListener('click', () => {
  if (window.innerWidth <= 900) {
    // MOBILE: slide sidebar in/out
    sidebar.classList.toggle('active');
  } else {
    // DESKTOP: old behavior
    sidebar.classList.toggle('hidden');
    const content = document.querySelector('.content');
    content.classList.toggle('full');
  }
});

// Optional: close sidebar on mobile when clicking outside
window.addEventListener('click', function(e) {
  if (
    window.innerWidth <= 900 &&
    sidebar.classList.contains('active') &&
    !sidebar.contains(e.target) &&
    !toggleBtn.contains(e.target)
  ) {
    sidebar.classList.remove('active');
  }
});