<nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background-color: black;">
    <div class="container">
      <a class="navbar-brand" href="index.php">MK TRAVEL</a>
      <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse" data-bs-toggle="collapse" data-target="#navbarResponsive" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarResponsive">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item">
            <a class="nav-link" href="index.php">Home</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="about.php">About</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="services.php">Services</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="contact.php">Contact</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="gallery.php">Gallery</a>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownBlog" data-toggle="dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              Login Panel
            </a>

            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownBlog">
              <a class="dropdown-item" href="admin/">Admin Login</a>
              <a class="dropdown-item" href="usr/">Client Login</a>
            </div>

          </li>
        </ul>
      </div>
    </div>
    
</nav>
+

<script>
document.addEventListener('DOMContentLoaded', function () {
  var loginToggle = document.getElementById('navbarDropdownBlog');
  if (loginToggle) {
    loginToggle.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      var parent = this.closest('.dropdown');
      var menu = parent ? parent.querySelector('.dropdown-menu') : null;
      if (menu) {
        var isOpen = menu.classList.contains('show');
        document.querySelectorAll('.navbar .dropdown-menu.show').forEach(function (m) {
          m.classList.remove('show');
          if (m.parentElement) m.parentElement.classList.remove('show');
        });
        if (!isOpen) {
          menu.classList.add('show');
          if (parent) parent.classList.add('show');
          this.setAttribute('aria-expanded', 'true');
        } else {
          this.setAttribute('aria-expanded', 'false');
        }
      }
    });

    document.addEventListener('click', function (e) {
      if (!e.target.closest('.dropdown')) {
        document.querySelectorAll('.navbar .dropdown-menu.show').forEach(function (m) {
          m.classList.remove('show');
          if (m.parentElement) m.parentElement.classList.remove('show');
          var toggle = m.parentElement ? m.parentElement.querySelector('.dropdown-toggle') : null;
          if (toggle) toggle.setAttribute('aria-expanded', 'false');
        });
      }
    });
  }

  var navToggler = document.querySelector('.navbar-toggler');
  var navCollapse = document.getElementById('navbarResponsive');
  if (navToggler && navCollapse) {
    navToggler.addEventListener('click', function (e) {
      if (!window.jQuery) {
        navCollapse.classList.toggle('show');
      }
    });
  }
});
</script>