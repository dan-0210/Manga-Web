<div class="modal fade" id="settingsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cài đặt đọc truyện</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Chế độ đọc</label>
                    <select class="form-select" id="readingModeSelect">
                        <option value="vertical">Cuộn dọc</option>
                        <option value="horizontal">Cuộn ngang</option>
                        <option value="single">Từng trang</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kích thước ảnh</label>
                    <input type="range" class="form-range" id="imageScale" min="50" max="150" value="100">
                    <div class="text-center"><span id="scaleValue">100%</span></div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tự động chuyển chapter</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="autoNextChapter">
                        <label class="form-check-label" for="autoNextChapter">Bật</label>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>