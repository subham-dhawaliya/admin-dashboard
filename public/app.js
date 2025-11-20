// Front-end auth with Laravel backend API
// Using Laravel sessions for authentication

function setSession(user) {
    localStorage.setItem("dd_session", JSON.stringify({ userId: user.id, role: user.role, username: user.username, email: user.email }));
}

function getSession() {
    try {
        return JSON.parse(localStorage.getItem("dd_session") || "null");
    } catch {
        return null;
    }
}

function clearSession() {
    localStorage.removeItem("dd_session");
}

function showAlert(el, type, message) {
    if (!el) return;
    el.classList.remove("d-none", "alert-success", "alert-danger", "alert-warning", "alert-info");
    el.classList.add(`alert-${type}`);
    el.textContent = message;
}

// Helper function for API calls
async function apiCall(url, options = {}) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    const defaultOptions = {
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        },
        credentials: 'same-origin',
    };

    if (csrfToken) {
        defaultOptions.headers['X-CSRF-TOKEN'] = csrfToken;
    }

    const mergedOptions = {
        ...defaultOptions,
        ...options,
        headers: {
            ...defaultOptions.headers,
            ...(options.headers || {}),
        },
        body: options.body || null
    };

    try {
        const response = await fetch(url, mergedOptions);
        const data = await response.json();

        if (!response.ok) {
            const error = new Error(data.message || 'Request failed');
            error.errors = data.errors;
            error.data = data;
            throw error;
        }

        return data;
    } catch (error) {
        throw error;
    }
}

// Utils
function escapeHtml(str) {
    return String(str)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

// Auth API
window.Auth = {
    async register({ username, email, password, password_confirmation }) {
        const data = await apiCall('/api/register', {
            method: 'POST',
            body: JSON.stringify({ username, email, password, password_confirmation }),
        });
        return data.user;
    },

    async login({ email, password }) {
        const data = await apiCall('/api/login', {
            method: 'POST',
            body: JSON.stringify({ email, password }),
        });
        setSession(data.user);
        return data.user;
    },

    async logout() {
        try {
            await apiCall('/api/logout', { method: 'POST' });
        } catch (error) {
            console.error('Logout error:', error);
        } finally {
            clearSession();
        }
    },

    requireAuth(redirectIfMissing = true) {
        const session = getSession();
        if (!session && redirectIfMissing) {
            location.replace("/login");
        }
        return session;
    },

    async guardOnDashboard() {
        const session = this.requireAuth(true);
        if (!session) return;

        try {
            const data = await apiCall('/api/users');
            const currentUser = data.currentUser;

            const roleBadge = document.getElementById("roleBadge");
            const userBadge = document.getElementById("currentUserBadge");

            if (roleBadge) roleBadge.textContent = currentUser.role.toUpperCase();
            if (userBadge) userBadge.textContent = `${currentUser.username} (${currentUser.email})`;

            setSession(currentUser);
        } catch (error) {
            console.error('Error fetching user info:', error);
            if (error.message.includes('Unauthorized')) {
                clearSession();
                location.replace("/login");
                return;
            }
        }

        const logoutBtn = document.getElementById("logoutBtn");
        if (logoutBtn) {
            logoutBtn.addEventListener("click", async () => {
                await this.logout();
                location.replace("/login");
            });
        }

        history.pushState(null, "", location.href);
        window.addEventListener("popstate", function () {
            history.pushState(null, "", location.href);
        });
    }
};

// Dashboard Object
window.Dashboard = {
    currentPage: 1,
    perPage: 10,
    currentUserData: null,
    searchQuery: '',

    async render(page = 1) {
        try {
            this.currentPage = page;
            let url = `/api/users?page=${page}&per_page=${this.perPage}`;
            const data = await apiCall(url);

            if (!data.success) {
                console.error("Failed to fetch users");
                return;
            }

            this.currentUserData = data.currentUser;
            const tbody = document.getElementById("usersTbody");
            const roleBadge = document.getElementById("roleBadge");

            if (roleBadge) {
                roleBadge.textContent = data.currentUser.role.toUpperCase();
                roleBadge.className = `badge text-bg-${data.currentUser.role === 'admin' ? 'danger' : 'secondary'}`;
            }

            if (!tbody) return;

            let filteredUsers = data.users;
            if (this.searchQuery) {
                const query = this.searchQuery.toLowerCase();
                filteredUsers = data.users.filter(user =>
                    user.username.toLowerCase().includes(query) ||
                    user.email.toLowerCase().includes(query)
                );
            }

            tbody.innerHTML = "";

            if (filteredUsers.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="4" class="text-center text-muted">${this.searchQuery ? 'No users found matching your search' : 'No users found'}</td>
                    </tr>
                `;
            }

            filteredUsers.forEach(user => {
                const row = document.createElement("tr");
                row.innerHTML = `
                    <td>${escapeHtml(user.username)}</td>
                    <td>${escapeHtml(user.email)}</td>
                    <td><span class="badge ${user.role === 'admin' ? 'bg-danger' : 'bg-secondary'}">${user.role.toUpperCase()}</span></td>
                    <td>
                        <button class="btn btn-primary btn-sm btn-edit" data-id="${user.id}">Edit</button>
                        ${data.currentUser.role === 'admin' || data.currentUser.id === user.id ?
                        `<button class="btn btn-danger btn-sm btn-delete" data-id="${user.id}" data-username="${user.username}">Delete</button>` : ''}
                    </td>
                `;
                tbody.appendChild(row);
            });

            // Render pagination
            if (!this.searchQuery) {
                this.renderPagination(data.pagination);
            } else {
                const oldPagination = document.querySelector('.pagination-container');
                if (oldPagination) oldPagination.remove();
            }

        } catch (error) {
            console.error("Error rendering dashboard:", error);
        }
    },

    initSearchListener() {
        const searchInput = document.getElementById('userSearch');
        if (!searchInput) return;

        let searchTimer = null;

        searchInput.addEventListener('keyup', (e) => {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                this.searchQuery = e.target.value.trim();
                this.render(1);
            }, 300);
        });
    },

    renderPagination(pagination) {
        const usersTableCard = document.querySelector('.card.mb-4:has(#usersTbody)');
        if (!usersTableCard) return;
        const cardBody = usersTableCard.querySelector('.card-body');
        if (!cardBody) return;

        // Remove ALL old pagination elements (both .pagination-container and Laravel pagination)
        const oldPaginationContainer = cardBody.querySelector('.pagination-container');
        if (oldPaginationContainer) oldPaginationContainer.remove();
        
        // Remove Laravel pagination (nav with .pagination class)
        const oldLaravelPagination = cardBody.querySelector('nav');
        if (oldLaravelPagination && oldLaravelPagination.querySelector('.pagination')) {
            oldLaravelPagination.remove();
        }
        
        // Remove any standalone pagination elements
        cardBody.querySelectorAll('.pagination').forEach(pag => {
            if (!pag.closest('.pagination-container')) {
                pag.closest('nav')?.remove() || pag.remove();
            }
        });

        if (pagination.last_page <= 1) return;

        const paginationDiv = document.createElement('div');
        paginationDiv.className = 'pagination-container d-flex justify-content-between align-items-center mt-3 pt-3 border-top';

        const showingInfo = document.createElement('div');
        showingInfo.className = 'text-muted small';
        showingInfo.textContent = `Showing ${pagination.from || 0} to ${pagination.to || 0} of ${pagination.total} entries`;

        const paginationButtons = document.createElement('nav');
        paginationButtons.innerHTML = `
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item ${pagination.current_page === 1 ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${pagination.current_page - 1}">Previous</a>
                </li>
                ${this.generatePageNumbers(pagination)}
                <li class="page-item ${pagination.current_page === pagination.last_page ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${pagination.current_page + 1}">Next</a>
                </li>
            </ul>
        `;

        paginationDiv.appendChild(showingInfo);
        paginationDiv.appendChild(paginationButtons);
        cardBody.appendChild(paginationDiv);

        paginationButtons.querySelectorAll('.page-link').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const page = parseInt(e.target.dataset.page);
                if (page && page > 0 && page <= pagination.last_page) {
                    this.render(page);
                }
            });
        });
    },

    generatePageNumbers(pagination) {
        let html = '';
        const current = pagination.current_page;
        const last = pagination.last_page;

        let startPage = Math.max(1, current - 2);
        let endPage = Math.min(last, current + 2);

        if (current <= 3) endPage = Math.min(5, last);
        if (current >= last - 2) startPage = Math.max(1, last - 4);

        for (let i = startPage; i <= endPage; i++) {
            html += `<li class="page-item ${i === current ? 'active' : ''}">
                        <a class="page-link" href="#" data-page="${i}">${i}</a>
                    </li>`;
        }
        return html;
    },

    async openEditModal(userId) {
        try {
            const tbody = document.getElementById('usersTbody');
            const userRow = tbody.querySelector(`button.btn-edit[data-id="${userId}"]`)?.closest('tr');

            if (!userRow) return;

            const cells = userRow.querySelectorAll('td');
            const username = cells[0].textContent.trim();
            const email = cells[1].textContent.trim();
            const roleBadge = cells[2].querySelector('.badge');
            const role = roleBadge ? roleBadge.textContent.trim().toLowerCase() : 'user';

            document.getElementById('editUserId').value = userId;
            document.getElementById('editUsername').value = username;
            document.getElementById('editEmail').value = email;
            document.getElementById('editRole').value = role;
            document.getElementById('editPassword').value = '';
            document.getElementById('editPasswordConfirm').value = '';

            const roleContainer = document.getElementById('editRoleContainer');
            roleContainer.style.display = (this.currentUserData && this.currentUserData.role !== 'admin') ? 'none' : 'block';

            const modal = new bootstrap.Modal(document.getElementById('editUserModal'));
            modal.show();

        } catch (error) {
            console.error('Error opening edit modal:', error);
        }
    },

    async saveUser() {
        const form = document.getElementById('editUserForm');
        const userId = document.getElementById('editUserId').value;

        if (!form.checkValidity()) {
            form.classList.add('was-validated');
            return;
        }

        const password = document.getElementById('editPassword').value;
        const passwordConfirm = document.getElementById('editPasswordConfirm').value;

        if (password && password !== passwordConfirm) {
            alert('Passwords do not match!');
            return;
        }

        const formData = {
            username: document.getElementById('editUsername').value,
            email: document.getElementById('editEmail').value,
            role: document.getElementById('editRole').value,
        };

        if (password) {
            formData.password = password;
            formData.password_confirmation = passwordConfirm;
        }

        try {
            const response = await apiCall(`/api/users/${userId}`, {
                method: 'PUT',
                body: JSON.stringify(formData)
            });

            if (response.success) {
                const modalEl = document.getElementById('editUserModal');
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.hide();
                modalEl.addEventListener('hidden.bs.modal', () => {
                    document.body.classList.remove('modal-open');
                    document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());
                }, { once: true });

                this.render(this.currentPage);
            } else {
                alert(response.message || 'Failed to update user');
            }
        } catch (error) {
            console.error('Error updating user:', error);
            alert('An error occurred while updating the user');
        }
    },

    async deleteUser(userId, username) {
        const isSelfDelete = this.currentUserData.id == userId;
        const warningMessage = isSelfDelete ?
            `Are you sure you want to delete your own account? This action cannot be undone and you will be logged out.` :
            `Are you sure you want to delete this user? This action cannot be undone.`;

        if (!confirm(warningMessage)) return;

        try {
            const response = await apiCall(`/api/users/${userId}`, { method: 'DELETE' });

            if (response.success) {
                if (response.isSelfDelete) {
                    await window.Auth.logout();
                    window.location.href = '/login';
                    return;
                }
                this.render(this.currentPage);
            } else {
                alert(response.message || 'Failed to delete user');
            }
        } catch (error) {
            console.error('Error deleting user:', error);
            alert('An error occurred while deleting the user');
        }
    },

    async saveNewUser() {
        const form = document.getElementById("addUserForm");
        
        // Validate form
        if (!form.checkValidity()) {
            form.classList.add("was-validated");
            return;
        }

        const username = document.getElementById("addUsername").value.trim();
        const email = document.getElementById("addEmail").value.trim();
        const role = document.getElementById("addRole").value;
        const password = document.getElementById("addPassword").value;
        const password_confirmation = document.getElementById("addPasswordConfirm").value;

        // Check if passwords match
        if (password !== password_confirmation) {
            alert("Passwords do not match!");
            return;
        }

        try {
            // Send correct field name (username instead of name)
            const response = await apiCall("/api/users", {
                method: "POST",
                body: JSON.stringify({ 
                    username: username,
                    email: email, 
                    role: role, 
                    password: password, 
                    password_confirmation: password_confirmation 
                })
            });

            if (response.success || response.user) {
                // Close modal
                const modalEl = document.getElementById('addUserModal');
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.hide();
                
                // Clean up modal backdrop
                modalEl.addEventListener('hidden.bs.modal', () => {
                    document.body.classList.remove('modal-open');
                    document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());
                    
                    // Reset form
                    form.reset();
                    form.classList.remove('was-validated');
                }, { once: true });

                // Refresh the table
                this.render(this.currentPage);
                
                // Show success message
                alert('User created successfully!');
            }
        } catch (error) {
            console.error('Error creating user:', error);
            
            // Show detailed error message
            let errorMessage = 'An error occurred while creating user';
            
            if (error.errors) {
                // Laravel validation errors
                const errors = [];
                for (const field in error.errors) {
                    errors.push(...error.errors[field]);
                }
                errorMessage = errors.join('\n');
            } else if (error.message) {
                errorMessage = error.message;
            }
            
            alert(errorMessage);
        }
    },

    openAddUserModal() {
        document.getElementById('addUsername').value = '';
        document.getElementById('addEmail').value = '';
        document.getElementById('addRole').value = 'user';
        document.getElementById('addPassword').value = '';
        document.getElementById('addPasswordConfirm').value = '';

        const modal = new bootstrap.Modal(document.getElementById('addUserModal'));
        modal.show();
    }

};

// Login/Register wiring
window.addEventListener("DOMContentLoaded", async () => {
    const loginForm = document.getElementById("loginForm");
    const registerForm = document.getElementById("registerForm");
    const alertEl = document.getElementById("authAlert");

    if (document.body && (location.pathname === "/login" || location.pathname === "/register")) {
        const session = getSession();
        if (session) {
            try {
                await apiCall('/api/users');
                location.replace("/dashboard");
                return;
            } catch (error) {
                clearSession();
            }
        }
    }

    function applyValidation(form) {
        form.addEventListener("submit", (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add("was-validated");
        }, false);
    }
    if (loginForm) applyValidation(loginForm);
    if (registerForm) applyValidation(registerForm);

    if (loginForm) {
        loginForm.addEventListener("submit", async (e) => {
            e.preventDefault(); e.stopPropagation();
            const email = document.getElementById("loginEmail").value.trim();
            const password = document.getElementById("loginPassword").value;
            try {
                await window.Auth.login({ email, password });
                showAlert(alertEl, "success", "Login successful! Redirecting...");
                setTimeout(() => location.replace("/dashboard"), 500);
            } catch (err) {
                showAlert(alertEl, "danger", err.message || "Login failed.");
            }
        });
    }

    if (registerForm) {
        registerForm.addEventListener("submit", async (e) => {
            e.preventDefault(); e.stopPropagation();
            const username = document.getElementById("regUsername").value.trim();
            const email = document.getElementById("regEmail").value.trim();
            const password = document.getElementById("regPassword").value;
            const password_confirmation = document.getElementById("regConfirm").value;
            
            if (password !== password_confirmation) {
                showAlert(alertEl, "danger", "Passwords do not match.");
                return;
            }

            try {
                await window.Auth.register({ username, email, password, password_confirmation });
                showAlert(alertEl, "success", "Registration successful! Redirecting to login...");
                setTimeout(() => location.replace("/login"), 1000);
            } catch (err) {
                let errorMessage = "Registration failed.";
                if (err.errors) {
                    const errors = [];
                    for (const field in err.errors) errors.push(...err.errors[field]);
                    errorMessage = errors.join(', ');
                } else if (err.message) errorMessage = err.message;
                showAlert(alertEl, "danger", errorMessage);
            }
        });
    }

});

// GLOBAL CLICK HANDLER
document.addEventListener('click', (e) => {

    // ===== EDIT BUTTON =====
    const editBtn = e.target.closest('.btn-edit');
    if (editBtn) {
        const id = editBtn.dataset.id;
        window.Dashboard.openEditModal(id);
        return;
    }

    // ===== DELETE BUTTON =====
    const deleteBtn = e.target.closest('.btn-delete');
    if (deleteBtn) {
        const id = deleteBtn.dataset.id;
        const username = deleteBtn.dataset.username || "User";
        window.Dashboard.deleteUser(id, username);
        return;
    }

    // ===== ADD USER BUTTON =====
    const addBtn = e.target.closest('#openAddUserBtn');
    if (addBtn) {
        window.Dashboard.openAddUserModal();
        return;
    }

    // ===== SAVE EDIT BUTTON =====
    const saveEditBtn = e.target.closest('#saveEditBtn');
    if (saveEditBtn) {
        window.Dashboard.saveUser();
        return;
    }

});