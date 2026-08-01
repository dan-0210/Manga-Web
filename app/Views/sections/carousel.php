<div id="mainCarousel" class="carousel slide main-carousel carousel-vignette" data-bs-ride="carousel" data-bs-interval="15000">
    <div class="carousel-thumbnails">
        <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="carousel-thumb active" aria-current="true" aria-label="One Piece">
            <img src="<?= base_url('images/OP.png') ?>" alt="One Piece">
            <div class="thumb-title"></div>
        </button>
        <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1" class="carousel-thumb" aria-label="Naruto">
            <img src="<?= base_url('images/Naruto1.png') ?>" alt="Naruto">
            <div class="thumb-title"></div>
        </button>
        <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2" class="carousel-thumb" aria-label="Attack on Titan">
            <img src="<?= base_url('images/AOT-banner.jpg') ?>" alt="Attack on Titan">
            <div class="thumb-title"></div>
        </button>
    </div>

    <div class="carousel-inner">
        <div class="carousel-item active" data-audio="<?= base_url('audio/OPtheme.mp3') ?>">
            <img src="<?= base_url('images/OP.png') ?>" class="d-block w-100" alt="One Piece">
            <div class="carousel-caption d-none d-md-block">
                <h2>One Piece</h2>
                <p>Hãy tham gia vào cuộc phiêu lưu kỳ thú của Luffy và những người bạn trên con đường tìm tới kho báu của đại dương. Khám phá thế giới rộng lớn với những trận chiến epic và tình bạn bất diệt.</p>
                <a href="<?= base_url('manga/one-piece') ?>" class="btn btn-main">ĐỌC NGAY 
                </a>
            </div>
        </div>
        <div class="carousel-item" data-audio="<?= base_url('audio/Narutotheme.mp3') ?>">
            <img src="<?= base_url('images/Naruto1.png') ?>" class="d-block w-100" alt="Naruto">
            <div class="carousel-caption d-none d-md-block">
                <h2>Naruto</h2>
                <p>Naruto Uzumaki - một cậu bé mồ côi với con cáo chín đuôi bị phong ấn trong người. Theo dõi hành trình từ ninja tập sự đến Hokage trong thế giới ninja đầy thử thách.</p>
                <a href="<?= base_url('manga/naruto') ?>" class="btn btn-main">ĐỌC NGAY
                </a>
            </div>
        </div>
        <div class="carousel-item" data-audio="<?= base_url('audio/AOT_theme.mp3') ?>">
            <img src="<?= base_url('images/AOT-banner.jpg') ?>" class="d-block w-100" alt="Attack on Titan">
            <div class="carousel-caption d-none d-md-block">
                <h2>Attack on Titan</h2>
                <p>Eren Yeager và những người bạn chiến đấu chống lại những Titan khổng lồ để bảo vệ nhân loại. Một câu chuyện đầy bi tráng về tự do và hy sinh.</p>
                <a href="<?= base_url('manga/attack-on-titan') ?>" class="btn btn-main">ĐỌC NGAY
                </a>
            </div>
        </div>
    </div>

    <!-- Navigation Controls
    <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Trước</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Sau</span>
    </button> -->
    
    <!-- 🔊 Nút điều khiển âm thanh -->
    <style>
    #audioToggle {
        position: absolute;
        bottom: 15px;
        right: 20px;
        z-index: 1000;
        background-color: rgba(0, 0, 0, 0.7);
        color: white;
        border: 2px solid white;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
        box-shadow: 0 0 10px rgba(255,255,255,0.6);
        animation: pulse 2s infinite;
        transition: background-color 0.3s ease, transform 0.3s ease;
    }

    #audioToggle:hover {
        background-color: rgba(255, 255, 255, 0.15);
        transform: scale(1.05);
    }

    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.4);
        }
        70% {
            box-shadow: 0 0 0 12px rgba(255, 255, 255, 0);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(255, 255, 255, 0);
        }
    }
    </style>

    <button id="audioToggle">
        <i class="bi bi-pause-fill" id="audioIcon"></i>
    </button>
</div>

<!-- 🎵 Phần tử audio -->
<audio id="carouselAudio" autoplay loop></audio>

<!-- Script điều khiển âm thanh và thumbnails -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const audio = document.getElementById("carouselAudio");
    const audioToggle = document.getElementById("audioToggle");
    const audioIcon = document.getElementById("audioIcon");
    const carousel = document.getElementById("mainCarousel");
    const thumbnails = document.querySelectorAll(".carousel-thumb");

    let isAudioPausedByUser = false; // 🔒 Theo dõi nếu người dùng tự dừng nhạc

    // Function to update active thumbnail
    function updateActiveThumbnail(slideIndex) {
        thumbnails.forEach((thumb, index) => {
            thumb.classList.toggle('active', index === slideIndex);
        });
    }

    function updateAudio() {
        const activeSlide = carousel.querySelector(".carousel-item.active");
        const audioSrc = activeSlide.getAttribute("data-audio");

        if (audioSrc && audio.src !== audioSrc) {
            audio.src = audioSrc;
            audio.load();
        }

        // 🔒 Chỉ play nếu không bị người dùng tắt
        if (!isAudioPausedByUser) {
            audio.play().then(() => {
                audioIcon.className = "bi bi-pause-fill";
            }).catch(e => {
                console.warn("Không thể tự động phát nhạc:", e);
            });
        }
    }

    // Bắt đầu phát nhạc lần đầu sau tương tác đầu tiên của người dùng
    function tryAutoplayOnce() {
        updateAudio();
        document.removeEventListener("click", tryAutoplayOnce);
        document.removeEventListener("scroll", tryAutoplayOnce);
        document.removeEventListener("touchstart", tryAutoplayOnce);
    }

    document.addEventListener("click", tryAutoplayOnce);
    document.addEventListener("scroll", tryAutoplayOnce);
    document.addEventListener("touchstart", tryAutoplayOnce);

    updateAudio(); // Gọi lần đầu

    // 👇 Khi chuyển slide
    carousel.addEventListener("slid.bs.carousel", function (event) {
        const activeSlide = carousel.querySelector(".carousel-item.active");
        const newSrc = activeSlide.getAttribute("data-audio");

        // Update active thumbnail
        updateActiveThumbnail(event.to);

        if (newSrc && audio.src !== newSrc) {
            audio.src = newSrc;
            audio.load();
        }

        if (!isAudioPausedByUser) {
            audio.play().then(() => {
                audioIcon.className = "bi bi-pause-fill";
            }).catch((err) => {
                console.warn("Không phát được nhạc:", err);
            });
        } else {
            // 🔇 Nếu người dùng đã dừng, thì ngắt âm luôn
            audio.pause();
        }
    });

    // 👇 Khi người dùng bấm nút phát/dừng
    audioToggle.addEventListener("click", function () {
        if (audio.paused) {
            isAudioPausedByUser = false;
            audio.play().then(() => {
                audioIcon.className = "bi bi-pause-fill";
            }).catch(() => {});
        } else {
            isAudioPausedByUser = true;
            audio.pause();
            audioIcon.className = "bi bi-play-fill";
        }
    });

    // Add click events for thumbnails
    thumbnails.forEach((thumb, index) => {
        thumb.addEventListener('click', function() {
            updateActiveThumbnail(index);
        });
    });
});
</script>