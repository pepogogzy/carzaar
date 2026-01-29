import './bootstrap';

import Alpine from 'alpinejs';

// Simple WebSocket for real-time messaging
window.ChatSocket = {
    connections: {},
    
    connect(messageId, callbacks) {
        if (this.connections[messageId]) {
            return this.connections[messageId];
        }
        
        const protocol = window.location.protocol === 'https:' ? 'wss:' : 'ws:';
        const wsUrl = `${protocol}//localhost:8080/app/local-key`;
        
        const ws = new WebSocket(wsUrl);
        ws.onopen = () => {
            console.log('Connected to WebSocket');
            // Subscribe to the message channel
            ws.send(JSON.stringify({
                event: 'pusher:subscribe',
                data: {
                    channel: `private-message.${messageId}`,
                    auth: {
                        headers: {
                            'Authorization': 'Bearer ' + document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    }
                }
            }));
        };
        
        ws.onmessage = (event) => {
            const data = JSON.parse(event.data);
            if (data.event === 'message.sent' && callbacks.onMessage) {
                callbacks.onMessage(data.data);
            }
        };
        
        ws.onerror = (error) => {
            console.error('WebSocket error:', error);
        };
        
        ws.onclose = () => {
            console.log('WebSocket connection closed');
            // Auto-reconnect after 3 seconds
            setTimeout(() => this.connect(messageId, callbacks), 3000);
        };
        
        this.connections[messageId] = ws;
        return ws;
    },
    
    disconnect(messageId) {
        if (this.connections[messageId]) {
            this.connections[messageId].close();
            delete this.connections[messageId];
        }
    }
};

// Fallback polling method for when WebSocket is not available
window.ChatPolling = {
    intervals: {},
    
    start(messageId, callback) {
        if (this.intervals[messageId]) {
            return;
        }
        
        this.intervals[messageId] = setInterval(() => {
            fetch(`/messages/${messageId}/replies`)
                .then(response => response.json())
                .then(data => {
                    if (data.replies && data.replies.length > 0) {
                        callback(data.replies);
                    }
                })
                .catch(error => console.error('Polling error:', error));
        }, 5000); // Poll every 5 seconds
    },
    
    stop(messageId) {
        if (this.intervals[messageId]) {
            clearInterval(this.intervals[messageId]);
            delete this.intervals[messageId];
        }
    }
};

window.Alpine = Alpine;

Alpine.start();
