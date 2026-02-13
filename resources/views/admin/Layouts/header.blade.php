<header class="admin-header">
    <div class="header-left">
        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm me-3">
            <i class="fas fa-home me-1"></i> Beranda
        </a>
    </div>

    <div class="header-right">
        <div class="d-flex align-items-center gap-3">

            {{-- USER DROPDOWN --}}
            <div class="dropdown">
                <a href="#"
                   class="d-flex align-items-center text-decoration-none p-2 rounded-2"
                   data-bs-toggle="dropdown"
                   style="transition: all 0.2s ease;">
                    
                    <div class="position-relative">
                        <img src="{{ auth()->user()->photo
                            ? asset('storage/' . auth()->user()->photo) . '?v=' . time()
                            : asset('images/default-avatar.png') }}"
                            class="rounded-circle border border-b-2 border-danger"
                            width="38" height="38"
                            alt="{{ auth()->user()->username }}">
                        <span class="position-absolute bottom-0 end-0 bg-success rounded-circle"
                              style="width: 10px; height: 10px; border: 2px solid white;"></span>
                    </div>
                    
                    <span class="ms-2 fw-semibold text-dark">
                        {{ auth()->user()->username }}
                    </span>
                    <i class="fas fa-chevron-down ms-2 text-muted small"></i>
                </a>

                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg" 
                    style="min-width: 200px; border-radius: 10px;">

                    {{-- PENGATURAN --}}
                    <li>
                        <a class="dropdown-item d-flex align-items-center py-2"
                           href="#"
                           data-bs-toggle="modal"
                           data-bs-target="#profileModal">
                            <i class="fas fa-user-edit me-2 text-primary"></i> 
                            <span>Edit Profil</span>
                        </a>
                    </li>

                    <li><hr class="dropdown-divider my-1"></li>

                    {{-- LOGOUT --}}
                    <li>
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button class="dropdown-item d-flex align-items-center py-2 text-danger">
                                <i class="fas fa-sign-out-alt me-2"></i> 
                                <span>Logout</span>
                            </button>
                        </form>
                    </li>

                </ul>
            </div>

        </div>
    </div>
</header>

{{-- ================= MODAL PROFILE ================= --}}
<div class="modal fade" id="profileModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 10px;">

            {{-- MODAL HEADER --}}
            <div class="modal-header border-bottom bg-light py-2 px-3">
                <h6 class="modal-title fw-bold mb-0">
                    <i class="fas fa-user-edit me-2 text-danger"></i> Edit Profil
                </h6>
                <button type="button" 
                        class="btn-close btn-sm" 
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            {{-- MODAL BODY --}}
            <form action="{{ route('profile.update') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  id="profileForm">
                @csrf
                @method('PUT')

                <div class="modal-body p-3">
                    
                    {{-- FOTO PROFIL --}}
                    <div class="text-center mb-3">
                        <div class="avatar-upload-wrapper position-relative d-inline-block">
                            <img id="previewPhoto"
                                 src="{{ auth()->user()->photo
                                    ? asset('storage/' . auth()->user()->photo) . '?v=' . time()
                                    : asset('images/default-avatar.png') }}"
                                 class="rounded-circle border border- border-danger"
                                 width="70" height="70"
                                 style="object-fit: cover;">
                            <label for="photoUpload" 
                                   class="position-absolute bottom-0 end-0 bg-danger text-white rounded-circle"
                                   style="width: 24px; height: 24px; cursor: pointer; font-size: 10px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-camera"></i>
                                <input type="file"
                                       id="photoUpload"
                                       name="photo"
                                       class="d-none"
                                       accept="image/*"
                                       onchange="previewImage(this)">
                            </label>
                        </div>
                    </div>

                    {{-- USERNAME --}}
                    <div class="mb-2">
                        <label class="form-label small mb-1">Username</label>
                        <input type="text"
                               name="username"
                               class="form-control form-control-sm"
                               value="{{ auth()->user()->username }}"
                               required>
                    </div>
                     {{-- USERNAME --}}
                    <div class="mb-2">
                        <label class="form-label small mb-1">Name</label>
                        <input type="text"
                               name="name"
                               class="form-control form-control-sm"
                               value="{{ auth()->user()->name }}"
                               required>
                        </div>

                    {{-- PASSWORD BARU --}}
                    <div class="mb-2">
                        <label class="form-label small mb-1">Password Baru</label>
                        <div class="input-group input-group-sm mb-1">
                            <input type="password"
                                   name="password"
                                   id="newPassword"
                                   class="form-control"
                                   placeholder="Password baru">
                            <button class="btn btn-outline-secondary btn-sm" 
                                    type="button"
                                    onclick="togglePassword('newPassword', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        
                        {{-- KONFIRMASI PASSWORD --}}
                        <div class="input-group input-group-sm">
                            <input type="password"
                                   name="password_confirmation"
                                   id="confirmPassword"
                                   class="form-control"
                                   placeholder="Konfirmasi password">
                            <button class="btn btn-outline-secondary btn-sm" 
                                    type="button"
                                    onclick="togglePassword('confirmPassword', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        
                        <small class="text-muted mt-1 d-block" style="font-size: 11px;">
                            Kosongkan jika tidak ingin mengubah password
                        </small>
                    </div>

                </div>

                {{-- MODAL FOOTER --}}
                <div class="modal-footer border-top py-2 px-3">
                    <button type="submit"
                            class="btn btn-danger btn-sm w-100"
                            id="submitBtn">
                        <i class="fas fa-save me-1"></i> Simpan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
<script src="{{ asset('admin/js/header.js') }}"></script>

