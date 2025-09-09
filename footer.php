    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-3 mb-4">
                    <h5>Neural Booking</h5>
                    <p>Your trusted platform for hotel and apartment bookings worldwide.</p>
                    <div class="d-flex">
                        <a href="#" class="text-light me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Company</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-light text-decoration-none">About Us</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Careers</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Blog</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Press</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Support</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-light text-decoration-none">Help Center</a></li>
                        <li><a href="contact.php" class="text-light text-decoration-none">Contact Us</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Privacy Policy</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Terms of Service</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Subscribe</h5>
                    <p>Get the latest deals and travel inspiration</p>
                    <form>
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Your email">
                            <button class="btn btn-primary" type="button">Subscribe</button>
                        </div>
                    </form>
                </div>
            </div>
            <hr class="bg-light">
            <div class="text-center">
                <p class="mb-0">&copy; 2023 Neural Booking. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Live Chat Button -->
    <button class="btn btn-primary rounded-circle p-3 chat-btn" id="chatBtn">
        <i class="fas fa-comments fa-lg"></i>
    </button>

    <!-- Chat Container -->
    <div class="chat-container" id="chatContainer">
        <div class="chat-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Neural Booking Support</h6>
            <button class="btn btn-sm btn-light" id="closeChat">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="chat-messages" id="chatMessages">
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                Hello! How can we help you today?
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
        <div class="chat-input">
            <div class="input-group">
                <input type="text" class="form-control" placeholder="Type your message..." id="chatInput">
                <button class="btn btn-primary" type="button" id="sendMessage">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Chat functionality
        document.getElementById('chatBtn').addEventListener('click', function() {
            document.getElementById('chatContainer').style.display = 'flex';
        });
        
        document.getElementById('closeChat').addEventListener('click', function() {
            document.getElementById('chatContainer').style.display = 'none';
        });
        
        document.getElementById('sendMessage').addEventListener('click', function() {
            const messageInput = document.getElementById('chatInput');
            const message = messageInput.value.trim();
            
            if (message) {
                // Add user message to chat
                addMessageToChat(message, 'user');
                
                // Clear input
                messageInput.value = '';
                
                // Send to webhook
                sendToWebhook(message);
            }
        });
        
        function addMessageToChat(message, sender) {
            const chatMessages = document.getElementById('chatMessages');
            const messageDiv = document.createElement('div');
            messageDiv.classList.add('mb-2');
            
            if (sender === 'user') {
                messageDiv.classList.add('text-end');
                messageDiv.innerHTML = `<span class="badge bg-primary p-2">${message}</span>`;
            } else {
                messageDiv.innerHTML = `<span class="badge bg-secondary p-2">${message}</span>`;
            }
            
            chatMessages.appendChild(messageDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
        
        function sendToWebhook(message) {
            const webhookUrl = 'https://sanojules.app.n8n.cloud/webhook-test/e4e623a7-dbbb-401d-9fcd-4cd936f6d844';
            
            fetch(webhookUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ message: message })
            })
            .then(response => response.json())
            .then(data => {
                // Simulate AI response (in a real implementation, this would come from the webhook response)
                setTimeout(() => {
                    const responses = [
                        "Thank you for your message. How can I assist you with your booking?",
                        "I'd be happy to help you find the perfect accommodation. What are your travel dates?",
                        "We have several options available. What's your budget range?",
                        "I can help you with that. Which destination are you interested in?",
                        "Great question! Our cancellation policy allows free cancellation up to 24 hours before check-in."
                    ];
                    
                    const randomResponse = responses[Math.floor(Math.random() * responses.length)];
                    addMessageToChat(randomResponse, 'bot');
                }, 1000);
            })
            .catch(error => {
                console.error('Error sending message to webhook:', error);
                setTimeout(() => {
                    addMessageToChat("I'm sorry, I'm experiencing technical difficulties. Please try again later or contact support@neuralbooking.com.", 'bot');
                }, 1000);
            });
        }
        
        // Allow sending message with Enter key
        document.getElementById('chatInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                document.getElementById('sendMessage').click();
            }
        });
    </script>
</body>
</html>