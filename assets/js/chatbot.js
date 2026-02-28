// Chatbot JavaScript
document.addEventListener('DOMContentLoaded', function() {
    const chatButton = document.querySelector('.chat-button');
    const chatWindow = document.querySelector('.chat-window');
    const closeBtn = document.querySelector('.close-btn');
    const chatInput = document.querySelector('.chat-input input');
    const sendBtn = document.querySelector('.chat-input button');
    const messagesContainer = document.querySelector('.chat-messages');
    const typingIndicator = document.querySelector('.typing-indicator');

    // Responses object
    const responses = {
        products: "We offer a variety of delicious desserts including cakes, cookies, brownies, and more! Check out our shop page for the full menu.",
        orders: "To place an order, visit our shop page, add items to your cart, and proceed to checkout. We accept online payments.",
        delivery: "We provide delivery within the city limits. Delivery fees apply based on distance. Orders are delivered within 1-2 hours.",
        business: "Sweet Delights is a family-owned dessert business committed to providing high-quality, freshly baked goods. We're located in the heart of the city.",
        default: "I'm sorry, I didn't understand that. Can you please rephrase your question? You can ask about our products, orders, delivery, or business information."
    };

    // Function to add message
    function addMessage(text, sender) {
        const messageDiv = document.createElement('div');
        messageDiv.classList.add('message', sender);
        messageDiv.textContent = text;
        messagesContainer.appendChild(messageDiv);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    // Function to show typing indicator
    function showTyping() {
        typingIndicator.style.display = 'block';
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    // Function to hide typing indicator
    function hideTyping() {
        typingIndicator.style.display = 'none';
    }

    // Function to get response
    function getResponse(message) {
        const lowerMessage = message.toLowerCase();
        if (lowerMessage.includes('product')) {
            return responses.products;
        } else if (lowerMessage.includes('order')) {
            return responses.orders;
        } else if (lowerMessage.includes('deliver')) {
            return responses.delivery;
        } else if (lowerMessage.includes('business') || lowerMessage.includes('about')) {
            return responses.business;
        } else {
            return responses.default;
        }
    }

    // Toggle chat window
    chatButton.addEventListener('click', function() {
        chatWindow.classList.toggle('open');
    });

    closeBtn.addEventListener('click', function() {
        chatWindow.classList.remove('open');
    });

    // Send message
    function sendMessage() {
        const message = chatInput.value.trim();
        if (message) {
            addMessage(message, 'user');
            chatInput.value = '';
            showTyping();
            setTimeout(() => {
                hideTyping();
                const response = getResponse(message);
                addMessage(response, 'bot');
            }, 1500); // Simulate typing delay
        }
    }

    sendBtn.addEventListener('click', sendMessage);
    chatInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });
});