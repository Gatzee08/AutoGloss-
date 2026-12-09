/**
 * AutoGloss Week 13 — Laravel REST API & JWT Client Service
 * Menghubungkan Frontend SPA (cross-origin) ke Backend Laravel API
 * menggunakan Fetch API, JSON, JWT Bearer Token, dan FormData.
 */

const LaravelApiService = {
    STORAGE_KEYS: {
        BASE_URL: 'autogloss_laravel_api_url',
        TOKEN: 'autogloss_jwt_token',
        USER: 'autogloss_jwt_user'
    },

    DEFAULT_BASE_URL: 'http://127.0.0.1:8000',
    lastTrace: null,

    getBaseUrl() {
        const saved = localStorage.getItem(this.STORAGE_KEYS.BASE_URL);
        return (saved || this.DEFAULT_BASE_URL).replace(/\/+$/, '');
    },

    setBaseUrl(url) {
        const cleaned = (url || this.DEFAULT_BASE_URL).trim().replace(/\/+$/, '');
        localStorage.setItem(this.STORAGE_KEYS.BASE_URL, cleaned);
        return cleaned;
    },

    getToken() {
        return localStorage.getItem(this.STORAGE_KEYS.TOKEN) || null;
    },

    setToken(token, user = null) {
        if (token) {
            localStorage.setItem(this.STORAGE_KEYS.TOKEN, token);
        } else {
            localStorage.removeItem(this.STORAGE_KEYS.TOKEN);
        }
        if (user) {
            localStorage.setItem(this.STORAGE_KEYS.USER, JSON.stringify(user));
        } else if (!token) {
            localStorage.removeItem(this.STORAGE_KEYS.USER);
        }
    },

    getUser() {
        try {
            const raw = localStorage.getItem(this.STORAGE_KEYS.USER);
            return raw ? JSON.parse(raw) : null;
        } catch (e) {
            return null;
        }
    },

    clearAuth() {
        localStorage.removeItem(this.STORAGE_KEYS.TOKEN);
        localStorage.removeItem(this.STORAGE_KEYS.USER);
    },

    isAuthenticated() {
        return !!this.getToken();
    },

    isCrossOrigin() {
        try {
            const apiOrigin = new URL(this.getBaseUrl()).origin;
            return window.location.origin !== apiOrigin;
        } catch (e) {
            return true;
        }
    },

    buildHeaders({ json = false, withAuth = true, customToken = null } = {}) {
        const headers = {
            'Accept': 'application/json'
        };
        if (json) {
            headers['Content-Type'] = 'application/json';
        }
        const token = customToken !== null ? customToken : this.getToken();
        if (withAuth && token) {
            headers['Authorization'] = `Bearer ${token}`;
        }
        return headers;
    },

    async request(path, { method = 'GET', body = null, isFormData = false, withAuth = true, customToken = null } = {}) {
        const url = `${this.getBaseUrl()}${path.startsWith('/') ? path : '/' + path}`;
        const headers = this.buildHeaders({
            json: !isFormData && body !== null,
            withAuth,
            customToken
        });

        const fetchOptions = {
            method,
            mode: 'cors',
            headers
        };

        if (body !== null) {
            fetchOptions.body = isFormData ? body : JSON.stringify(body);
        }

        const startedAt = performance.now();
        try {
            const response = await fetch(url, fetchOptions);
            const durationMs = Math.round(performance.now() - startedAt);

            let data = null;
            const contentType = response.headers.get('content-type') || '';
            if (contentType.includes('application/json')) {
                data = await response.json();
            } else {
                const text = await response.text();
                try {
                    data = JSON.parse(text);
                } catch (_) {
                    data = { raw: text };
                }
            }

            this.lastTrace = {
                timestamp: new Date().toLocaleTimeString('id-ID'),
                method,
                url,
                origin: window.location.origin,
                crossOrigin: this.isCrossOrigin(),
                status: response.status,
                ok: response.ok,
                durationMs,
                sentAuthHeader: !!headers['Authorization'],
                response: data
            };

            if (!response.ok) {
                const errMessage = this.extractErrorMessage(data, response.status);
                const err = new Error(errMessage);
                err.status = response.status;
                err.payload = data;
                err.trace = this.lastTrace;
                throw err;
            }

            return {
                status: response.status,
                data,
                trace: this.lastTrace
            };
        } catch (err) {
            if (!err.trace) {
                const durationMs = Math.round(performance.now() - startedAt);
                this.lastTrace = {
                    timestamp: new Date().toLocaleTimeString('id-ID'),
                    method,
                    url,
                    origin: window.location.origin,
                    crossOrigin: this.isCrossOrigin(),
                    status: 'NETWORK / CORS ERROR',
                    ok: false,
                    durationMs,
                    sentAuthHeader: !!headers['Authorization'],
                    response: {
                        error: err.message,
                        hint: 'Pastikan server Laravel aktif di ' + this.getBaseUrl() + ' dan origin ' + window.location.origin + ' diizinkan di config/cors.php'
                    }
                };
                err.trace = this.lastTrace;
            }
            throw err;
        }
    },

    extractErrorMessage(data, status) {
        if (data && data.errors) {
            const firstKey = Object.keys(data.errors)[0];
            if (firstKey && Array.isArray(data.errors[firstKey]) && data.errors[firstKey][0]) {
                return data.errors[firstKey][0];
            }
        }
        if (data && data.message) {
            return `HTTP ${status}: ${data.message}`;
        }
        return `HTTP Error ${status}`;
    },

    // =========================================================================
    // AUTHENTICATION (JWT)
    // =========================================================================
    async login(email, password) {
        const res = await this.request('/api/login', {
            method: 'POST',
            body: { email, password },
            withAuth: false
        });
        if (res.data && res.data.access_token) {
            this.setToken(res.data.access_token, res.data.user || null);
        }
        return res;
    },

    async logout() {
        try {
            if (this.getToken()) {
                await this.request('/api/logout', { method: 'POST' });
            }
        } finally {
            this.clearAuth();
        }
    },

    async getCurrentUser() {
        return this.request('/api/user', { method: 'GET' });
    },

    // =========================================================================
    // PROGRAM API CRUD (PROTECTED WITH BEARER TOKEN)
    // =========================================================================
    async getPrograms(customToken = null) {
        return this.request('/api/programs', {
            method: 'GET',
            customToken
        });
    },

    async createProgram({ name, description = '', imageFile = null }) {
        if (imageFile) {
            const formData = new FormData();
            formData.append('name', name);
            formData.append('description', description || '');
            formData.append('image', imageFile);
            return this.request('/api/programs', {
                method: 'POST',
                body: formData,
                isFormData: true
            });
        }

        return this.request('/api/programs', {
            method: 'POST',
            body: { name, description }
        });
    },

    async updateProgram(id, { name, description = '', imageFile = null }) {
        if (imageFile) {
            // PHP tidak mem-parsing multipart/form-data pada HTTP PUT native,
            // gunakan POST + _method=PUT (Laravel Method Spoofing) untuk FormData file upload.
            const formData = new FormData();
            formData.append('_method', 'PUT');
            formData.append('name', name);
            formData.append('description', description || '');
            formData.append('image', imageFile);
            return this.request(`/api/programs/${id}`, {
                method: 'POST',
                body: formData,
                isFormData: true
            });
        }

        return this.request(`/api/programs/${id}`, {
            method: 'PUT',
            body: { name, description }
        });
    },

    async deleteProgram(id) {
        return this.request(`/api/programs/${id}`, {
            method: 'DELETE'
        });
    },

    // =========================================================================
    // PRODUCTS API NORMALIZER (LARAVEL -> STOREFRONT FORMAT)
    // =========================================================================
    normalizeLaravelProduct(item) {
        if (!item || typeof item !== 'object') return item;
        const categoryName = (item.category && item.category.name)
            ? item.category.name
            : (item.category_name || item.category || 'Cat Mobil');

        return {
            id: item.code || String(item.id),
            dbId: item.id,
            code: item.code || `PRD-${item.id}`,
            name: item.name,
            category: categoryName,
            subCategory: item.sub_category || item.subCategory || categoryName,
            price: Number(item.price || 0),
            originalPrice: Number(item.original_price || item.originalPrice || item.price || 0),
            isPromo: Boolean(item.is_promo ?? item.isPromo ?? false),
            discountPercent: Number(item.discount_percent ?? item.discountPercent ?? 0),
            stock: Number(item.stock ?? 0),
            unit: item.unit || '1 Liter',
            rating: Number(item.rating ?? 4.8),
            soldCount: Number(item.sold_count ?? item.soldCount ?? 0),
            image: item.image_url || item.image || 'https://images.unsplash.com/photo-1617814076367-b759c7d7e738?auto=format&fit=crop&w=600&q=80',
            badge: item.badge || 'STANDARD',
            description: item.description || '',
            features: Array.isArray(item.features) ? item.features : []
        };
    }
};
