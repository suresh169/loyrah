<footer id="contact">
    <div class="footer-content">
        <!-- Brand Column -->
        <div class="footer-brand">
            <h2>Laryoh Fashion</h2>
            <p>
                Empowering style through exclusive collections. Affordable fashion designed for elegance and comfort,
                bringing you the best in women's wear.
            </p>
        </div>

        <!-- Quick Links -->
        <div class="footer-links">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="collection.php">Collection</a></li>
                <li><a href="categories.php">Categories</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>

        <!-- Policy -->
        <div class="footer-links">
            <h3>Policy</h3>
            <ul>
                <li><a href="privacy.php">Privacy Policy</a></li>
                <li><a href="shipping.php">Shipping Policy</a></li>
                <li><a href="terms.php">Terms & Conditions</a></li>
                <li><a href="return.php">Return Policy</a></li>
            </ul>
        </div>

        <!-- Contact -->
        <div class="footer-links">
            <h3>Contact</h3>
            <a href="https://maps.app.goo.gl/1ULdRrPBiPGxYowP8" target="_blank" class="contact-info-item" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                <i class="fas fa-map-marker-alt" style="width: 25px; text-align: center;"></i>
                <span>Coimbatore, India</span>
            </a>
            <a href="mailto:laryoh1119@gmail.com" class="contact-info-item" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                <i class="fas fa-envelope" style="width: 25px; text-align: center;"></i>
                <span>laryoh1119@gmail.com</span>
            </a>
            <a href="tel:+919087968376" class="contact-info-item" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                <i class="fas fa-phone-alt" style="width: 25px; text-align: center;"></i>
                <span>+91 90879 68376</span>
            </a>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="copyright">
            &copy; 2025 <strong>Laryoh Fashion</strong> All Rights Reserved
        </div>
        <div class="social-links" style="display: flex; gap: 20px;">
            <a href="https://www.instagram.com/laryoh_fashion?utm_source=qr&igsh=MWhxaDRmcXd5ejh0NQ==" target="_blank" style="color: #ffffff; font-size: 1.8rem; transition: transform 0.3s;"><i class="fab fa-instagram"></i></a>
            <a href="https://youtube.com/@laryohfashion?si=bBgo8x_dAgo_NARK" target="_blank" style="color: #ffffff; font-size: 1.8rem; transition: transform 0.3s;"><i class="fab fa-youtube"></i></a>
            <a href="https://wa.me/919087968376" target="_blank" style="color: #ffffff; font-size: 1.8rem; transition: transform 0.3s;"><i class="fab fa-whatsapp"></i></a>
            <a href="https://maps.app.goo.gl/1ULdRrPBiPGxYowP8" target="_blank" style="color: #ffffff; font-size: 1.8rem; transition: transform 0.3s;"><i class="fas fa-map-marker-alt"></i></a>
        </div>
    </div>
</footer>

<?php if(!isset($_SESSION['admin_id'])): ?>
<!-- Chat Popup System -->
<div id="chat-popup" style="position: fixed; bottom: 30px; right: 30px; z-index: 9999; font-family: 'Inter', sans-serif;">
    <!-- Chat Icon -->
    <button id="chat-toggle-btn" onclick="toggleChat()" style="width: 60px; height: 60px; border-radius: 50%; background: #2c3e50; color: white; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.2); cursor: pointer; display: flex; align-items: center; justify-content: center; transition: transform 0.3s;">
        <i class="fas fa-comment-dots" style="font-size: 28px;"></i>
    </button>

    <!-- Chat Box -->
    <div id="chat-box" style="position: absolute; bottom: 80px; right: 0; width: 350px; height: 450px; background: white; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); display: none; flex-direction: column; overflow: hidden; border: 1px solid #f1f1f1;">
        <!-- Header -->
        <div style="background: #2c3e50; padding: 1rem; color: white; display: flex; justify-content: space-between; align-items: center;">
            <span style="font-weight: 600;">Laryoh Support</span>
            <button onclick="toggleChat()" style="background: none; border: none; color: white; cursor: pointer; font-size: 1.2rem;">&times;</button>
        </div>

        <!-- Messages Area -->
        <div id="user-chat-messages" style="flex: 1; padding: 1rem; overflow-y: auto; background: #f9fafb; display: flex; flex-direction: column; gap: 10px;">
            <?php if (!isset($_SESSION['user_id'])): ?>
                <div style="text-align: center; margin-top: 50%;">
                    <p style="margin-bottom: 1rem;">Please login to chat with us.</p>
                    <a href="user/login.php" style="background: #2c3e50; color: white; padding: 8px 16px; border-radius: 20px; text-decoration: none; font-size: 0.9rem;">Login</a>
                </div>
            <?php else: ?>
                <div style="text-align: center; color: #999; font-size: 0.8rem; margin-top: 10px;">Start a conversation</div>
            <?php endif; ?>
        </div>

        <!-- Input Area -->
        <?php if (isset($_SESSION['user_id'])): ?>
        <form id="user-chat-form" style="padding: 1rem; border-top: 1px solid #eee; background: white; display: flex; gap: 8px; align-items: center;">
            <label for="user-chat-file" style="cursor: pointer; color: #666; padding: 5px;" title="Attach Image (Max 20MB)">
                <i class="fas fa-paperclip"></i>
            </label>
            <input type="file" id="user-chat-file" accept="image/*" style="display: none;">
            <input type="text" id="user-chat-input" placeholder="Type a message..." style="flex: 1; padding: 10px; border: 1px solid #e2e8f0; border-radius: 20px; outline: none; font-size: 0.9rem;">
            <button type="submit" style="width: 40px; height: 40px; border-radius: 50%; background: #2c3e50; color: white; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-paper-plane" style="font-size: 0.9rem;"></i>
            </button>
        </form>
        <?php endif; ?>
    </div>
</div>

<script>
    function toggleChat() {
        const chatBox = document.getElementById('chat-box');
        const btn = document.getElementById('chat-toggle-btn');
        if (chatBox.style.display === 'none' || chatBox.style.display === '') {
            chatBox.style.display = 'flex';
            btn.style.transform = 'scale(0.9)';
            <?php if (isset($_SESSION['user_id'])): ?>
                loadUserMessages();
            <?php endif; ?>
        } else {
            chatBox.style.display = 'none';
            btn.style.transform = 'scale(1)';
        }
    }

    <?php if (isset($_SESSION['user_id'])): ?>
    function loadUserMessages() {
        fetch('api/chat_fetch.php')
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const container = document.getElementById('user-chat-messages');
                    container.innerHTML = data.messages.map(msg => `
                        <div style="display: flex; justify-content: ${msg.sender === 'user' ? 'flex-end' : 'flex-start'};">
                            <div style="max-width: 80%; padding: 8px 12px; border-radius: 12px; background: ${msg.sender === 'user' ? '#2c3e50' : '#e2e8f0'}; color: ${msg.sender === 'user' ? 'white' : '#333'}; font-size: 0.9rem;">
                                ${msg.attachment ? `<img src="${msg.attachment}" style="max-width: 100%; border-radius: 8px; margin-bottom: 5px; display: block; cursor: pointer;" onclick="openImageModal('${msg.attachment}')">` : ''}
                                ${msg.message}
                            </div>
                        </div>
                    `).join('');
                    container.scrollTop = container.scrollHeight;
                }
            });
    }

    document.getElementById('user-chat-form')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const input = document.getElementById('user-chat-input');
        const fileInput = document.getElementById('user-chat-file');
        const msg = input.value.trim();
        const file = fileInput.files[0];

        if (!msg && !file) return;

        // Size check 20MB
        if (file && file.size > 20 * 1024 * 1024) {
            alert('File size exceeds 20MB limit.');
            return;
        }

        const formData = new FormData();
        formData.append('message', msg);
        if (file) {
            formData.append('attachment', file);
        }

        // Optimistic UI update
        const container = document.getElementById('user-chat-messages');
        let previewHtml = '';
        if (file) {
            previewHtml = `<div style="font-style: italic; font-size: 0.8rem; margin-bottom: 5px;"><i class="fas fa-spinner fa-spin"></i> Uploading...</div>`;
        }

        container.innerHTML += `
            <div style="display: flex; justify-content: flex-end;">
                <div style="max-width: 80%; padding: 8px 12px; border-radius: 12px; background: #2c3e50; color: white; font-size: 0.9rem;">
                    ${previewHtml}
                    ${msg}
                </div>
            </div>
        `;
        container.scrollTop = container.scrollHeight;
        input.value = '';
        fileInput.value = '';

        fetch('api/chat_submit.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                loadUserMessages(); // Refresh to show actual image
            } else {
                alert('Failed to send: ' + (data.message || 'Unknown error'));
            }
        });
    });

    // Poll for new messages every 3s
    setInterval(() => {
        if (document.getElementById('chat-box').style.display === 'flex') {
            loadUserMessages();
        }
    }, 3000);
    <?php endif; ?>
</script>
<?php endif; ?>

<script>
    // Image Modal Logic (Global Footer)
    function openImageModal(src) {
        const modal = document.getElementById('imgModal');
        const modalImg = document.getElementById('imgModalContent');
        if(modal && modalImg) {
            modal.style.display = "flex";
            modalImg.src = src;
        }
    }

    function closeImageModal() {
        const modal = document.getElementById('imgModal');
        if(modal) modal.style.display = "none";
    }
    
    // Close on outside click
    window.addEventListener('click', function(e) {
        const modal = document.getElementById('imgModal');
        if (e.target == modal) {
            modal.style.display = "none";
        }
    });
</script>

<!-- Image Modal -->
<div id="imgModal" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; overflow:auto; background-color:rgba(0,0,0,0.9); align-items:center; justify-content:center;">
    <span style="position:absolute; top:20px; right:35px; color:#f1f1f1; font-size:40px; font-weight:bold; cursor:pointer;" onclick="closeImageModal()">&times;</span>
    <img class="modal-content" id="imgModalContent" style="margin:auto; display:block; width:80%; max-width:700px; max-height:90vh; object-fit:contain;">
</div>