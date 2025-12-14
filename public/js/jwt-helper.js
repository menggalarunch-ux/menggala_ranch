/**
 * JWT Helper - Utility untuk handle JWT token di frontend
 */

const JWT_HELPER = {
    // Get token from localStorage
    getToken: function() {
        return localStorage.getItem('jwt_token') || sessionStorage.getItem('jwt_token');
    },

    // Set token to localStorage
    setToken: function(token, remember = true) {
        if (remember) {
            localStorage.setItem('jwt_token', token);
        } else {
            sessionStorage.setItem('jwt_token', token);
        }
    },

    // Remove token
    removeToken: function() {
        localStorage.removeItem('jwt_token');
        sessionStorage.removeItem('jwt_token');
    },

    // Get user type
    getUserType: function() {
        return localStorage.getItem('user_type') || sessionStorage.getItem('user_type');
    },

    // Set user type
    setUserType: function(userType) {
        localStorage.setItem('user_type', userType);
    },

    // Remove user type
    removeUserType: function() {
        localStorage.removeItem('user_type');
        sessionStorage.removeItem('user_type');
    },

    // Make authenticated API request
    apiRequest: async function(url, options = {}) {
        const token = this.getToken();
        
        const defaultOptions = {
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            }
        };

        if (token) {
            defaultOptions.headers['Authorization'] = `Bearer ${token}`;
        }

        const mergedOptions = {
            ...defaultOptions,
            ...options,
            headers: {
                ...defaultOptions.headers,
                ...(options.headers || {})
            }
        };

        try {
            const response = await fetch(url, mergedOptions);
            
            // If unauthorized, remove token and redirect
            if (response.status === 401) {
                this.removeToken();
                this.removeUserType();
                window.location.href = '/login';
                return null;
            }

            return response;
        } catch (error) {
            console.error('API Request Error:', error);
            throw error;
        }
    },

    // Check if user is authenticated
    isAuthenticated: function() {
        return !!this.getToken();
    },

    // Logout
    logout: async function() {
        const token = this.getToken();
        
        if (token) {
            try {
                await this.apiRequest('/api/logout', {
                    method: 'POST'
                });
            } catch (error) {
                console.error('Logout error:', error);
            }
        }

        this.removeToken();
        this.removeUserType();
        window.location.href = '/';
    }
};

// Auto-store token from session flash message
document.addEventListener('DOMContentLoaded', function() {
    // Check if there's a token in the page (from session flash)
    const tokenElement = document.querySelector('[data-jwt-token]');
    const userTypeElement = document.querySelector('[data-user-type]');
    
    if (tokenElement) {
        const token = tokenElement.getAttribute('data-jwt-token');
        const userType = userTypeElement ? userTypeElement.getAttribute('data-user-type') : null;
        
        if (token) {
            JWT_HELPER.setToken(token);
            if (userType) {
                JWT_HELPER.setUserType(userType);
            }
        }
    }
});

