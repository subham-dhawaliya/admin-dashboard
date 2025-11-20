<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login | Dashboard Demo</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="{{ asset('styles.css') }}" />
  </head>
  <body class="bg-dark">
    <nav class="navbar navbar-expand-lg navbar-dark bg-warning">
      <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ route('login') }}">Dashboard Demo</a>
      </div>
    </nav>

    <main class="container py-5">
      <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
          <div class="card shadow-sm">
            <div class="card-body p-4">
              <ul class="nav nav-pills mb-4" id="authTab" role="tablist">
                <li class="nav-item" role="presentation">
                  <button
                    class="nav-link active"
                    id="login-tab"
                    data-bs-toggle="pill"
                    data-bs-target="#login-pane"
                    type="button"
                    role="tab"
                    aria-controls="login-pane"
                    aria-selected="true"
                  >
                    Login
                  </button>
                </li>
                <li class="nav-item" role="presentation">
                  <button
                    class="nav-link"
                    id="register-tab"
                    data-bs-toggle="pill"
                    data-bs-target="#register-pane"
                    type="button"
                    role="tab"
                    aria-controls="register-pane"
                    aria-selected="false"
                  >
                    Register
                  </button>
                </li>
              </ul>
              <div class="tab-content">
                <div
                  class="tab-pane fade show active"
                  id="login-pane"
                  role="tabpanel"
                  aria-labelledby="login-tab"
                >
                  <form id="loginForm" class="needs-validation" novalidate>
                    <div class="mb-3">
                      <label for="loginEmail" class="form-label">Email</label>
                      <input
                        type="email"
                        class="form-control"
                        id="loginEmail"
                        placeholder="Enter Your Email"
                        required
                      />
                      <div class="invalid-feedback">Valid email is required.</div>
                    </div>
                    <div class="mb-3">
                      <label for="loginPassword" class="form-label">Password</label>
                      <input
                        type="password"
                        class="form-control"
                        id="loginPassword"
                        placeholder="••••••••"
                        required
                      />
                      <div class="invalid-feedback">Password is required.</div>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Login</button>
                  </form>
                </div>

                <div
                  class="tab-pane fade"
                  id="register-pane"
                  role="tabpanel"
                  aria-labelledby="register-tab"
                >
                  <form id="registerForm" class="needs-validation" novalidate>
                    <div class="row g-3">
                      <div class="col-12">
                        <label for="regUsername" class="form-label">Username</label>
                        <input
                          type="text"
                          class="form-control"
                          id="regUsername"
                          placeholder="Enter Your Username"
                          required
                        />
                        <div class="invalid-feedback">Username is required.</div>
                      </div>
                      <div class="col-12">
                        <label for="regEmail" class="form-label">Email</label>
                        <input
                          type="email"
                          class="form-control"
                          id="regEmail"
                          placeholder="Enter Your Email"
                          required
                        />
                        <div class="invalid-feedback">Valid email is required.</div>
                      </div>
                      <div class="col-12">
                        <label for="regPassword" class="form-label">Password</label>
                        <input
                          type="password"
                          class="form-control"
                          id="regPassword"
                          placeholder="Create a password"
                          minlength="6"
                          required
                        />
                        <div class="invalid-feedback">Min 6 characters.</div>
                      </div>
                      <div class="col-12">
                        <label for="regConfirm" class="form-label">Confirm Password</label>
                        <input
                          type="password"
                          class="form-control"
                          id="regConfirm"
                          placeholder="Re-enter password"
                          minlength="6"
                          required
                        />
                        <div class="invalid-feedback">Passwords must match.</div>
                      </div>
                      <div class="col-12">
                        <button class="btn btn-success w-100" type="submit">
                          Create Account
                        </button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>

              <div id="authAlert" class="alert mt-4 d-none" role="alert"></div>
            </div>
          </div>
        </div>
      </div>
    </main>

     <footer class="py-4 bg-success mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-light">Copyright &copy; Your Website created by subham 2025</div>
                            <div>
                                <a href="#" class="text-light">Privacy Policy</a>
                                &middot;
                                <a href="#" class="text-light">Terms &amp; Conditions</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
</footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('app.js') }}"></script>
  </body>
  </html>

