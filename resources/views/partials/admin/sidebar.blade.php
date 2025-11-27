<div class="sidebar-wrapper">
  <div style="padding: 20px; border-bottom: 1px solid rgba(44,62,80,0.2); margin-bottom: 20px; text-align: center;">
    <div style="color: #2c3e50; font-weight: bold; font-size: 16px;">{{ Auth::user()->nama }}</div>
    <div style="color: rgba(44,62,80,0.7); font-size: 14px;">{{ ucfirst(Auth::user()->role) }}</div>
  </div>
  <ul class="nav flex-column">
    <li class="nav-item">
      <a class="nav-link active" href="{{ route('admin.dashboard') }}" data-section="dashboard">
        <i class="bi bi-speedometer2"></i> Dashboard
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="#verifikasi" data-section="verifikasi">
        <i class="bi bi-file-text"></i> Artikel
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="#kategori" data-section="kategori">
        <i class="bi bi-folder"></i> Kategori
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="#users" data-section="users">
        <i class="bi bi-people"></i> Users
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="#laporan" data-section="laporan">
        <i class="bi bi-file-earmark-bar-graph"></i> Laporan
      </a>
    </li>
  </ul>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebarLinks = document.querySelectorAll('.sidebar-wrapper .nav-link[href^="#"]');
    
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            sidebarLinks.forEach(l => l.classList.remove('active'));
            this.classList.add('active');
            
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
                
                targetElement.style.transition = 'all 0.3s ease';
                targetElement.style.transform = 'scale(1.02)';
                targetElement.style.boxShadow = '0 8px 25px rgba(0,0,0,0.2)';
                
                setTimeout(() => {
                    targetElement.style.transform = 'scale(1)';
                    targetElement.style.boxShadow = '0 4px 15px rgba(0,0,0,0.1)';
                }, 300);
            }
        });
    });
});
</script>
