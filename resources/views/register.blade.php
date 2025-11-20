<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register | Dashboard Demo</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="{{ asset('styles.css') }}" />
  </head>
  <body class="bg-black">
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
              <h4 class="mb-4">Create Account</h4>
              
              <form id="registerForm" class="needs-validation" novalidate>
                <div class="row g-3">
                  <div class="col-12">
                    <label for="regUsername" class="form-label">Username</label>
                    <input
                      type="text"
                      class="form-control"
                      id="regUsername"
                      placeholder="john_doe"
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
                      placeholder="you@example.com"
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
                    <button class="btn btn-outline-success w-100" type="submit">
                      Create Account
                    </button>
                  </div>
                  <div class="col-12 text-center">
                    <small class="text-muted">
                      Already have an account? 
                      <a href="{{ route('login') }}" class="text-decoration-none">Login here</a>
                    </small>
                  </div>
                </div>
              </form>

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

