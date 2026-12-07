<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $__env->yieldContent('title', 'Bandeng Samudra Temanggung'); ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <style>
    html, body {
      width: 100%;
      max-width: 100vw;
      overflow-x: hidden;
      margin: 0;
      padding: 0;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background-color: #02121e;
      color: #ffffff;
      min-height: 100vh;
      position: relative;
    }

    body::before {
      content: "";
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background-image: 
        linear-gradient(rgba(2, 18, 30, 0.4), rgba(2, 18, 30, 0.15)),
        url("<?php echo e(asset('image/bg.jpeg')); ?>");
      background-size: cover;
      background-position: center top;
      background-repeat: no-repeat;
      z-index: -1;
    }

    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 30px;
      height: 90px;
      border-bottom: 1px solid rgba(0, 229, 255, 0.15);
      background: rgba(2, 18, 30, 0.85);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      position: fixed;
      top: 0;
      left: 0;
      z-index: 1000;
      width: 100%;
      max-width: 100vw;
    }

    main {
      padding-top: 90px;
    }

    main section[id] {
      scroll-margin-top: 102px;
    }

    .nav-brand {
      display: flex;
      align-items: center;
      flex-shrink: 0;
    }

    .nav-brand a {
      position: relative; 
      display: inline-flex; 
      align-items: center; 
      justify-content: center; 
      text-decoration: none; 
      width: 110px; 
      height: 75px;
    }

    .nav-menu {
      display: flex;
      gap: 35px;
      list-style: none;
      height: 100%;
      align-items: center;
    }

    .nav-menu a {
      color: #90a4ae;
      text-decoration: none;
      font-size: 17px;
      font-weight: 500;
      position: relative;
      height: 100%;
      display: flex;
      align-items: center;
      transition: color 0.25s ease;
    }

    .nav-menu a:hover {
      color: #00e5ff;
    }

    .nav-menu a::after {
      content: '';
      position: absolute;
      bottom: -1px;
      left: 0;
      width: 100%;
      height: 3.5px;
      background-color: #00e5ff;
      border-radius: 2px 2px 0 0;
      box-shadow: 0 0 12px #00e5ff;
      opacity: 0;
      transform: scaleX(0.4);
      transition: opacity 0.22s ease, transform 0.22s ease;
    }

    .nav-menu a.active {
      color: #ffffff;
      font-weight: 600;
    }

    .nav-menu a.active::after {
      opacity: 1;
      transform: scaleX(1);
    }

    .nav-right {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .search-box {
      display: flex;
      align-items: center;
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(0, 229, 255, 0.3);
      padding: 8px 18px;
      border-radius: 20px;
      gap: 10px;
      color: #90a4ae;
      font-size: 14px;
      backdrop-filter: blur(5px);
    }

    .search-box input {
      background: transparent;
      border: none;
      outline: none;
      color: #ffffff;
      font-size: 14px;
      max-width: 120px; 
    }

    .search-box input::placeholder {
      color: #90a4ae;
    }

    .btn-auth {
      text-decoration: none;
      font-size: 15px;
      font-weight: 500;
      padding: 9px 22px;
      border-radius: 8px;
      transition: all 0.3s;
      white-space: nowrap;
    }

    .btn-login {
      color: #ffffff;
    }

    .btn-login:hover {
      color: #00e5ff;
    }

    .btn-register {
      background: #ffffff;
      color: #02121e;
      font-weight: 600;
    }

    .btn-register:hover {
      background: #00e5ff;
    }
  </style>
  
  <?php echo $__env->yieldContent('styles'); ?>
</head>
<body>

  <nav class="navbar">
    <div class="nav-brand">
      <a href="<?php echo e(url('/')); ?>">
        <img src="<?php echo e(asset('image/Logo_Bandeng.png')); ?>" alt="Logo" style="width: 100%; height: 100%; object-fit: contain; mix-blend-mode: screen; filter: drop-shadow(0 0 2px rgba(0,229,255,0.4));">
        <img src="<?php echo e(asset('image/Nama_Logo.png')); ?>" alt="Bandeng Samudera" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 92%; height: auto; object-fit: contain; mix-blend-mode: screen; filter: brightness(2) contrast(1.5);">
      </a>
    </div>

    <ul class="nav-menu" id="headerNavMenu">
      <li><a href="<?php echo e(url('/')); ?>" data-section="top" class="<?php echo e(request()->is('/') && !request()->filled('cari') ? 'active' : ''); ?>">Beranda</a></li>
      <li><a href="<?php echo e(request()->is('/') ? '#daftar-bandeng' : url('/#daftar-bandeng')); ?>" data-section="daftar-bandeng" class="<?php echo e(request()->is('bandeng') || request()->filled('cari') ? 'active' : ''); ?>">Bandeng</a></li>
      <li><a href="<?php echo e(url('/cara-pesan')); ?>" class="<?php echo e(request()->is('cara-pesan') ? 'active' : ''); ?>">Cara Pesan</a></li>
      <li><a href="<?php echo e(url('/kontak')); ?>" class="<?php echo e(request()->is('kontak') ? 'active' : ''); ?>">Kontak</a></li>
      <li><a href="<?php echo e(request()->is('/') ? '#tentang-kami' : url('/#tentang-kami')); ?>" data-section="tentang-kami" class="<?php echo e(request()->is('tentang-kami') ? 'active' : ''); ?>">Tentang Kami</a></li>
    </ul>

    <div class="nav-range nav-right">
      <form action="<?php echo e(url('/bandeng')); ?>" method="GET" style="margin: 0; display: inline-block;">
        <div class="search-box">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" name="cari" value="<?php echo e(request('cari')); ?>" placeholder="Cari bandeng Sam...">
        </div>
      </form>
      
      <a href="<?php echo e(route('login')); ?>" class="btn-auth btn-login">Login</a>
      <a href="<?php echo e(route('register')); ?>" class="btn-auth btn-register">Registrasi</a>
    </div>
  </nav>

  <main>
    <?php echo $__env->yieldContent('content'); ?>
  </main>

  <script>
    (function () {
      const navLinks = Array.from(document.querySelectorAll('#headerNavMenu a[data-section]'));
      if (!navLinks.length) return;

      const navbarHeight = 90;
      const extraOffset = 14;
      let isAnimatingScroll = false;
      let scrollAnimationId = null;

      function setActiveLink(targetKey) {
        navLinks.forEach((link) => {
          link.classList.toggle('active', link.getAttribute('data-section') === targetKey);
        });
      }

      function animateScrollTo(targetY, duration = 650, onDone = null) {
        if (scrollAnimationId) {
          cancelAnimationFrame(scrollAnimationId);
        }
        const startY = window.scrollY || window.pageYOffset || 0;
        const maxScroll = Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
        const clampedTargetY = Math.min(Math.max(0, targetY), maxScroll);
        const distance = clampedTargetY - startY;

        if (Math.abs(distance) < 2) {
          window.scrollTo(0, clampedTargetY);
          if (typeof onDone === 'function') onDone();
          return;
        }

        isAnimatingScroll = true;
        const startTime = performance.now();

        function easeInOutCubic(t) {
          return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
        }

        function step(now) {
          const elapsed = now - startTime;
          const progress = Math.min(1, elapsed / duration);
          const eased = easeInOutCubic(progress);
          window.scrollTo(0, startY + distance * eased);

          if (progress < 1) {
            scrollAnimationId = requestAnimationFrame(step);
          } else {
            isAnimatingScroll = false;
            scrollAnimationId = null;
            if (typeof onDone === 'function') onDone();
          }
        }

        scrollAnimationId = requestAnimationFrame(step);
      }

      function updateActiveOnScroll() {
        if (isAnimatingScroll) return;

        const sectionLinks = navLinks.filter((link) => link.getAttribute('data-section') !== 'top');
        const sections = sectionLinks
          .map((link) => {
            const id = link.getAttribute('data-section');
            const el = document.getElementById(id);
            return el ? { id, el } : null;
          })
          .filter(Boolean);

        if (!sections.length) return;

        const currentScroll = (window.scrollY || window.pageYOffset || 0) + navbarHeight + extraOffset + 24;
        const nearBottom = window.innerHeight + (window.scrollY || window.pageYOffset || 0) >= document.documentElement.scrollHeight - 20;

        if (nearBottom) {
          setActiveLink(sections[sections.length - 1].id);
          return;
        }

        let activeId = 'top';
        for (const item of sections) {
          if (item.el.offsetTop <= currentScroll) {
            activeId = item.id;
          }
        }
        setActiveLink(activeId);
      }

      navLinks.forEach((link) => {
        link.addEventListener('click', function (e) {
          const key = this.getAttribute('data-section');
          const href = this.getAttribute('href') || '';

          if (key === 'top' && (href === '<?php echo e(url('/')); ?>' || href === '/')) {
            const topSection = document.querySelector('main');
            if (topSection && window.location.pathname === '/') {
              e.preventDefault();
              setActiveLink('top');
              animateScrollTo(0, 600, function () {
                if (window.location.hash) {
                  history.replaceState(null, '', '/');
                }
              });
            }
            return;
          }

          const hashIndex = href.indexOf('#');
          if (hashIndex !== -1) {
            const targetId = href.slice(hashIndex + 1);
            const targetEl = document.getElementById(targetId);
            if (targetEl) {
              e.preventDefault();
              setActiveLink(key);
              const destinationY = targetEl.getBoundingClientRect().top + (window.scrollY || window.pageYOffset || 0) - navbarHeight - extraOffset;
              animateScrollTo(destinationY, 680, function () {
                history.replaceState(null, '', '#' + targetId);
                updateActiveOnScroll();
              });
            }
          }
        });
      });

      window.addEventListener('scroll', updateActiveOnScroll, { passive: true });
      window.addEventListener('load', function () {
        if (window.location.hash) {
          const targetId = window.location.hash.slice(1);
          const targetEl = document.getElementById(targetId);
          const matchingLink = navLinks.find((link) => link.getAttribute('data-section') === targetId);
          if (matchingLink) setActiveLink(targetId);
          if (targetEl) {
            const destinationY = targetEl.getBoundingClientRect().top + (window.scrollY || window.pageYOffset || 0) - navbarHeight - extraOffset;
            setTimeout(function () {
              animateScrollTo(destinationY, 650);
            }, 60);
          }
        } else {
          updateActiveOnScroll();
        }
      });
    })();
  </script>

</body>
</html><?php /**PATH C:\laragon\www\Projek-Bandeng\resources\views/layouts/katalog.blade.php ENDPATH**/ ?>