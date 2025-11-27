<footer id="footer" class="footer" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); padding: 60px 0 20px 0;">

    <div class="container footer-top">
        <div class="row gy-4">
            <div class="col-lg-4 col-md-6 footer-about">
                <a href="{{ route('home') }}" class="logo d-flex align-items-center" style="text-decoration: none;">
                    <span class="sitename" style="color: #2c3e50; font-weight: bold; font-size: 24px;">E-Mading SMK</span>
                </a>
                <div class="footer-contact pt-3" style="color: #2c3e50;">
                    <p>SMK BAKTINUSANTARA 666</p>
                    <p>JL. PERCOBAAN KM. 17 NO. 65 CILEUNYI</p>
                    <p class="mt-3"><strong>Phone:</strong> <span>02270721934</span></p>
                    <p><strong>Email:</strong> <span>esemka.baknus666@gmail.com</span></p>
                </div>
                <div class="social-links d-flex mt-4">
                    
                    <a href="https://r.search.yahoo.com/_ylt=AwrKHA2d4hlpHwIAEADLQwx.;_ylu=Y29sbwNzZzMEcG9zAzEEdnRpZAMEc2VjA3Ny/RV=2/RE=1764513693/RO=10/RU=https%3a%2f%2fwww.facebook.com%2fSmk-BaktiNusantara-666-349481188533608%2f/RK=2/RS=HlT3L.cTZX2FjA1iySNyKRdVYzs-" style="background: #2c3e50; color: #fff; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 50%; margin-right: 10px;"><i class="bi bi-facebook"></i></a>
                    <a href="https://www.instagram.com/smkbaktinusantara666?igsh=cnJ6ams2emsxbnl4" style="background: #2c3e50; color: #fff; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 50%; margin-right: 10px;"><i class="bi bi-instagram"></i></a>
                    <a href="https://r.search.yahoo.com/_ylt=Awr1QJ5C4hlpHQIAiebLQwx.;_ylu=Y29sbwNzZzMEcG9zAzIEdnRpZAMEc2VjA3Ny/RV=2/RE=1764513603/RO=10/RU=https%3a%2f%2fid.linkedin.com%2fschool%2fsmkbaktinusantara666%2f/RK=2/RS=_qcE3VgWzCeDWKbgLft6E0nqcy0-" style="background: #2c3e50; color: #fff; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 50%;"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-3 footer-links">
                <h4 style="color: #2c3e50;">Menu</h4>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 10px;"><a href="{{ route('home') }}" style="color: #2c3e50; text-decoration: none;">Home</a></li>
                    <li style="margin-bottom: 10px;"><a href="{{ route('about') }}" style="color: #2c3e50; text-decoration: none;">About</a></li>
                </ul>
            </div>

            <div class="col-lg-2 col-md-3 footer-links">
                <h4 style="color: #2c3e50;">Kategori</h4>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 10px;"><a href="#" style="color: #2c3e50; text-decoration: none;">Pendidikan</a></li>
                    <li style="margin-bottom: 10px;"><a href="#" style="color: #2c3e50; text-decoration: none;">Prestasi</a></li>
                    <li style="margin-bottom: 10px;"><a href="#" style="color: #2c3e50; text-decoration: none;">Kegiatan Siswa</a></li>
                    <li style="margin-bottom: 10px;"><a href="#" style="color: #2c3e50; text-decoration: none;">Pengumuman</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-12 footer-newsletter">
                <h4 style="color: #2c3e50;">Newsletter</h4>
                <p style="color: #2c3e50;">Dapatkan informasi terbaru dari E-Mading SMK!</p>
                <form action="#" method="post" class="php-email-form">
                    @csrf
                    <div class="newsletter-form" style="display: flex; gap: 10px;">
                        <input type="email" name="email" required style="flex: 1; padding: 10px; border: 1px solid #2c3e50; border-radius: 5px;">
                        <input type="submit" value="Subscribe" style="background: #2c3e50; color: #fff; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">
                    </div>
                </form>
            </div>

        </div>
    </div>

    <div class="container copyright text-center mt-4" style="padding-top: 20px; border-top: 1px solid rgba(44, 62, 80, 0.2);">
        <p style="color: #2c3e50;">© <span>Copyright</span> <strong class="px-1 sitename">E-Mading SMK BAKTINUSANTARA 666</strong></p>
    </div>

</footer>
