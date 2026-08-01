document.addEventListener("DOMContentLoaded", function () {
    const container = document.getElementById("comments-container");
    const formBtn = document.getElementById("submit-comment");
    const input = document.getElementById("comment-content");

    if (!container || typeof mangaId === "undefined" || typeof chapterId === "undefined") return;

    let lastTreeBuilt = [];

    function loadComments() {
        fetch(`/api/comments/manga/${mangaId}/chapter/${chapterId}`)
            .then(res => res.json())
            .then(data => {
                if (data.status === "success") renderComments(data.comments);
            });
    }

    function buildTree(comments) {
        const map = {};
        const roots = [];
        comments.forEach(c => {
            c.children = [];
            c.id = Number(c.id);
            c.parent_id = c.parent_id !== null ? Number(c.parent_id) : null;
            map[c.id] = c;
        });
        comments.forEach(c => {
            if (c.parent_id && map[c.parent_id]) {
                map[c.parent_id].children.push(c);
            } else {
                roots.push(c);
            }
        });
        return roots;
    }

    function renderComments(comments) {
        if (comments.length === 0) {
            container.innerHTML = "<p>Chưa có bình luận nào.</p>";
            return;
        }
        lastTreeBuilt = buildTree(comments);
        container.innerHTML = '';
        renderTree(lastTreeBuilt, container);
    }

    function renderTree(nodes, parentEl) {
        nodes.forEach(c => {
            const commentEl = document.createElement("div");
            commentEl.classList.add("comment", "border", "p-2", "mb-2", "rounded");
            commentEl.style.marginLeft = c.parent_id ? "30px" : "0";

            const replyBoxId = `reply-box-${c.id}`;
            const repliesContainerId = `replies-${c.id}`;
            const toggleBtnId = `toggle-btn-${c.id}`;

            commentEl.innerHTML = `
                <strong>${c.username}</strong>
                <small class="text-muted"> (${c.created_at})</small>
                <p>${c.content}</p>
                ${isLoggedIn && !c.parent_id ? `<button class="btn btn-sm btn-outline-secondary reply-btn" data-id="${c.id}">Phản hồi</button>` : ''}
                ${c.children.length > 0 ? `<button class="btn btn-link text-primary p-0 toggle-replies-btn" id="${toggleBtnId}" data-id="${c.id}" data-open="false">Xem ${c.children.length} phản hồi</button>` : ''}
                <div class="reply-box mt-2" id="${replyBoxId}" style="display:none;"></div>
                <div class="replies-container ms-4 mt-2" id="${repliesContainerId}" style="display:none;"></div>
            `;

            parentEl.appendChild(commentEl);
        });
    }

    function findCommentById(id, nodes = lastTreeBuilt) {
        for (const node of nodes) {
            if (node.id == id) return node;
            if (node.children.length > 0) {
                const found = findCommentById(id, node.children);
                if (found) return found;
            }
        }
        return null;
    }

    if (formBtn) {
        formBtn.addEventListener("click", function () {
            const content = input.value.trim();
            if (!content) return;

            fetch('/api/comments', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                credentials: 'same-origin',
                body: JSON.stringify({
                    manga_id: mangaId,
                    chapter_id: chapterId,
                    content: content
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === "success") {
                    input.value = '';
                    loadComments();
                } else {
                    alert(data.message);
                }
            });
        });
    }

    container.addEventListener("click", function (e) {
        if (e.target.classList.contains("reply-btn")) {
            const commentId = e.target.dataset.id;
            const box = document.getElementById(`reply-box-${commentId}`);
            if (box.innerHTML === '') {
                box.innerHTML = `
                    <textarea class="form-control mb-2" rows="2" id="reply-content-${commentId}" placeholder="Nhập phản hồi..."></textarea>
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-primary send-reply" data-parent="${commentId}">Gửi phản hồi</button>
                        <button class="btn btn-sm btn-secondary cancel-reply" data-id="${commentId}">Hủy</button>
                    </div>
                `;
            }
            box.style.display = 'block';
        }

        if (e.target.classList.contains("send-reply")) {
            const parentId = e.target.dataset.parent;
            const content = document.getElementById(`reply-content-${parentId}`).value.trim();
            if (!content) return;

            fetch('/api/comments', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                credentials: 'same-origin',
                body: JSON.stringify({
                    manga_id: mangaId,
                    chapter_id: chapterId,
                    content: content,
                    parent_id: parseInt(parentId)
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === "success") {
                    loadComments();
                    const replyBox = document.getElementById(`reply-box-${parentId}`);
                    if (replyBox) {
                        replyBox.innerHTML = '';
                        replyBox.style.display = 'none';
                    }
                }
            });
        }

        if (e.target.classList.contains("cancel-reply")) {
            const commentId = e.target.dataset.id;
            const box = document.getElementById(`reply-box-${commentId}`);
            if (box) {
                box.innerHTML = '';
                box.style.display = 'none';
            }
        }

        if (e.target.classList.contains("toggle-replies-btn")) {
            const commentId = e.target.dataset.id;
            const repliesContainer = document.getElementById(`replies-${commentId}`);
            const comment = findCommentById(commentId);
            const isOpen = e.target.dataset.open === "true";

            if (isOpen) {
                repliesContainer.style.display = 'none';
                e.target.textContent = `Xem ${comment.children.length} phản hồi`;
                e.target.dataset.open = "false";
            } else {
                repliesContainer.innerHTML = '';
                renderTree(comment.children, repliesContainer);
                repliesContainer.style.display = 'block';
                e.target.textContent = "Ẩn phản hồi";
                e.target.dataset.open = "true";
            }
        }
    });

    loadComments();
});