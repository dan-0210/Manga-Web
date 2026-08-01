<?= $this->extend('templates/main') ?>

<?= $this->section('title') ?>
Điều khoản sử dụng - Manga7
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('css/authen/term.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="terms-page">
    <div class="container" id="terms-container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-8">
                <div class="terms-wrapper">
                    <!-- Header -->
                    <div class="terms-header text-center mb-5">
                        <h1 class="terms-title">Điều khoản sử dụng</h1>
                        <p class="terms-subtitle">Có hiệu lực từ ngày: <?= date('d/m/Y') ?></p>
                        <div class="terms-divider"></div>
                    </div>

                    <!-- Content -->
                    <div class="terms-content">
                        <!-- 1. Chấp nhận điều khoản -->
                        <section class="terms-section">
                            <h2 class="section-title">
                                <i class="fas fa-handshake me-2"></i>
                                1. Chấp nhận điều khoản
                            </h2>
                            <div class="section-content">
                                <p>Bằng việc truy cập và sử dụng website <strong>Manga7</strong>, bạn đồng ý tuân thủ và bị ràng buộc bởi các điều khoản và điều kiện sử dụng sau đây.</p>
                                <p>Nếu bạn không đồng ý với bất kỳ phần nào của các điều khoản này, vui lòng không sử dụng dịch vụ của chúng tôi.</p>
                            </div>
                        </section>

                        <!-- 2. Quyền và trách nhiệm của người dùng -->
                        <section class="terms-section">
                            <h2 class="section-title">
                                <i class="fas fa-user-check me-2"></i>
                                2. Quyền và trách nhiệm của người dùng
                            </h2>
                            <div class="section-content">
                                <div class="subsection">
                                    <h4>Quyền của bạn:</h4>
                                    <ul class="custom-list">
                                        <li>Đọc manga miễn phí trên nền tảng</li>
                                        <li>Tạo tài khoản và quản lý thông tin cá nhân</li>
                                        <li>Bình luận và tương tác với cộng đồng</li>
                                        <li>Theo dõi manga yêu thích</li>
                                    </ul>
                                </div>
                                
                                <div class="subsection">
                                    <h4>Trách nhiệm của bạn:</h4>
                                    <ul class="custom-list">
                                        <li>Cung cấp thông tin đăng ký chính xác và cập nhật</li>
                                        <li>Bảo mật thông tin tài khoản của mình</li>
                                        <li>Tôn trọng bản quyền và quyền sở hữu trí tuệ</li>
                                        <li>Không sử dụng dịch vụ cho mục đích bất hợp pháp</li>
                                        <li>Tuân thủ quy tắc cộng đồng khi bình luận</li>
                                    </ul>
                                </div>
                            </div>
                        </section>

                        <!-- 3. Nội dung và bản quyền -->
                        <section class="terms-section">
                            <h2 class="section-title">
                                <i class="fas fa-copyright me-2"></i>
                                3. Nội dung và bản quyền
                            </h2>
                            <div class="section-content">
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <strong>Lưu ý quan trọng về bản quyền</strong>
                                </div>
                                <p>Tất cả nội dung manga trên website này được chia sẻ với mục đích giải trí và giáo dục. Chúng tôi tôn trọng quyền tác giả và khuyến khích người dùng mua bản gốc để ủng hộ tác giả.</p>
                                <ul class="custom-list">
                                    <li>Không được tải xuống hoặc phân phối lại nội dung</li>
                                    <li>Không được sử dụng nội dung cho mục đích thương mại</li>
                                    <li>Báo cáo vi phạm bản quyền qua email hỗ trợ</li>
                                </ul>
                            </div>
                        </section>

                        <!-- 4. Quy tắc cộng đồng -->
                        <section class="terms-section">
                            <h2 class="section-title">
                                <i class="fas fa-users me-2"></i>
                                4. Quy tắc cộng đồng
                            </h2>
                            <div class="section-content">
                                <p>Để duy trì một môi trường tích cực, vui lòng tuân thủ các quy tắc sau:</p>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="rule-box allowed">
                                            <h5><i class="fas fa-check-circle me-2"></i>Được phép</h5>
                                            <ul>
                                                <li>Thảo luận về nội dung manga</li>
                                                <li>Chia sẻ cảm nhận cá nhân</li>
                                                <li>Gợi ý manga hay</li>
                                                <li>Hỗ trợ người dùng khác</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="rule-box forbidden">
                                            <h5><i class="fas fa-times-circle me-2"></i>Không được phép</h5>
                                            <ul>
                                                <li>Ngôn từ thù địch, phân biệt chủng tộc</li>
                                                <li>Spam hoặc quảng cáo</li>
                                                <li>Chia sẻ nội dung không phù hợp</li>
                                                <li>Tấn công cá nhân khác</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- 5. Bảo mật thông tin -->
                        <section class="terms-section">
                            <h2 class="section-title">
                                <i class="fas fa-shield-alt me-2"></i>
                                5. Bảo mật thông tin cá nhân
                            </h2>
                            <div class="section-content">
                                <p>Chúng tôi cam kết bảo vệ thông tin cá nhân của bạn:</p>
                                <ul class="custom-list">
                                    <li>Chỉ thu thập thông tin cần thiết cho dịch vụ</li>
                                    <li>Không chia sẻ thông tin với bên thứ ba</li>
                                    <li>Sử dụng mã hóa để bảo vệ dữ liệu</li>
                                    <li>Cho phép bạn xóa tài khoản bất cứ lúc nào</li>
                                </ul>
                            </div>
                        </section>

                        <!-- 6. Giới hạn trách nhiệm -->
                        <section class="terms-section">
                            <h2 class="section-title">
                                <i class="fas fa-info-circle me-2"></i>
                                6. Giới hạn trách nhiệm
                            </h2>
                            <div class="section-content">
                                <p>Manga7 cung cấp dịch vụ "như hiện tại" và không đảm bảo:</p>
                                <ul class="custom-list">
                                    <li>Dịch vụ luôn khả dụng 100%</li>
                                    <li>Tính chính xác của nội dung</li>
                                    <li>Không có lỗi hoặc gián đoạn</li>
                                </ul>
                                <p>Chúng tôi không chịu trách nhiệm cho bất kỳ thiệt hại nào phát sinh từ việc sử dụng dịch vụ.</p>
                            </div>
                        </section>

                        <!-- 7. Thay đổi điều khoản -->
                        <section class="terms-section">
                            <h2 class="section-title">
                                <i class="fas fa-edit me-2"></i>
                                7. Thay đổi điều khoản
                            </h2>
                            <div class="section-content">
                                <p>Chúng tôi có quyền cập nhật các điều khoản này bất cứ lúc nào. Các thay đổi sẽ có hiệu lực ngay khi được đăng tải trên website.</p>
                                <p>Việc tiếp tục sử dụng dịch vụ sau khi có thay đổi được coi là bạn đồng ý với điều khoản mới.</p>
                            </div>
                        </section>

                        <!-- 8. Liên hệ -->
                        <section class="terms-section">
                            <h2 class="section-title">
                                <i class="fas fa-envelope me-2"></i>
                                8. Thông tin liên hệ
                            </h2>
                            <div class="section-content">
                                <p>Nếu bạn có câu hỏi về các điều khoản này, vui lòng liên hệ:</p>
                                <div class="contact-info">
                                    <div class="contact-item">
                                        <i class="fas fa-envelope"></i>
                                        <span>Email: support@manga7.com</span>
                                    </div>
                                    <div class="contact-item">
                                        <i class="fas fa-phone"></i>
                                        <span>Hotline: 1900-xxxx</span>
                                    </div>
                                    <div class="contact-item">
                                        <i class="fas fa-clock"></i>
                                        <span>Thời gian hỗ trợ: 9:00 - 18:00 (T2-T6)</span>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>

                    <!-- Footer -->
                    <div class="terms-footer text-center mt-5">
                        <div class="footer-divider"></div>
                        <p class="footer-text">
                            <i class="fas fa-calendar-alt me-2"></i>
                            Cập nhật lần cuối: <?= date('d/m/Y H:i') ?>
                        </p>
                        <div class="footer-actions">
                            <a href="<?= base_url('auth/register') ?>" class="btn btn-primary">
                                <i class="fas fa-arrow-left me-2"></i>
                                Quay lại đăng ký
                            </a>
                            <button class="btn btn-outline-primary ms-2" onclick="window.print()">
                                <i class="fas fa-print me-2"></i>
                                In trang này
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Smooth scroll cho internal links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Progress indicator khi scroll
window.addEventListener('scroll', function() {
    const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
    const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
    const scrolled = (winScroll / height) * 100;
    
    let progressBar = document.getElementById('reading-progress');
    if (!progressBar) {
        progressBar = document.createElement('div');
        progressBar.id = 'reading-progress';
        progressBar.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: ${scrolled}%;
            height: 3px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            z-index: 9999;
            transition: width 0.1s ease;
        `;
        document.body.appendChild(progressBar);
    } else {
        progressBar.style.width = scrolled + '%';
    }
});
</script>
<?= $this->endSection() ?>