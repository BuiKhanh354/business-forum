function toggleAdminPwd() {
            const input = document.getElementById('adminPortalPwd');
            const icon = document.getElementById('adminPwdEyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fa-solid fa-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'fa-solid fa-eye';
            }
        }
