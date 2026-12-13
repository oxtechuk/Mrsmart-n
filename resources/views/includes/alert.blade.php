<style>
    .modern-toast {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 9999;
        min-width: 300px;
        max-width: 400px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        padding: 15px 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        transform: translateY(100px);
        opacity: 0;
        animation: slideUpFade 0.5s ease forwards;
        border-left: 5px solid;
    }
    
    .modern-toast.success { border-color: #00b533; }
    .modern-toast.error { border-color: #dc3545; }
    
    .modern-toast .icon {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .modern-toast.success .icon { background: rgba(0, 181, 51, 0.1); color: #00b533; }
    .modern-toast.error .icon { background: rgba(220, 53, 69, 0.1); color: #dc3545; }
    
    .modern-toast .content { flex-grow: 1; }
    .modern-toast .title {
        font-weight: 700;
        margin-bottom: 2px;
        font-size: 14px;
        color: #1a1a1a;
    }
    .modern-toast .message {
        font-size: 13px;
        color: #666;
        margin: 0;
        line-height: 1.4;
    }
    
    .modern-toast .close-btn {
        background: transparent;
        border: none;
        color: #999;
        cursor: pointer;
        padding: 5px;
        font-size: 16px;
        transition: color 0.2s;
    }
    .modern-toast .close-btn:hover { color: #333; }
    
    @keyframes slideUpFade {
        to { transform: translateY(0); opacity: 1; }
    }
    
    .modern-toast.fade-out { animation: fadeOutDown 0.5s ease forwards; }
    
    @keyframes fadeOutDown {
        to { transform: translateY(50px); opacity: 0; }
    }
</style>

@if (Session::has('success'))
<div class="modern-toast success" id="toast-success">
    <div class="icon">
        <i class="fas fa-check"></i>
    </div>
    <div class="content">
        <div class="title">{{ __('Success') }}</div>
        <p class="message">{{ Session::get('success') }}</p>
    </div>
    <button type="button" class="close-btn" onclick="destroyToast('toast-success')"><i class="fas fa-times"></i></button>
</div>
@endif

@if (Session::has('error'))
<div class="modern-toast error" id="toast-error">
    <div class="icon">
        <i class="fas fa-exclamation-triangle"></i>
    </div>
    <div class="content">
        <div class="title">{{ __('Error') }}</div>
        <p class="message">{{ Session::get('error') }}</p>
    </div>
    <button type="button" class="close-btn" onclick="destroyToast('toast-error')"><i class="fas fa-times"></i></button>
</div>
@endif

@if(count($errors) > 0)
<div class="modern-toast error" id="toast-validation">
    <div class="icon">
        <i class="fas fa-exclamation-circle"></i>
    </div>
    <div class="content">
        <div class="title">{{ __('Validation Error') }}</div>
        <ul class="message mb-0 pl-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    <button type="button" class="close-btn" onclick="destroyToast('toast-validation')"><i class="fas fa-times"></i></button>
</div>
@endif

<script>
    function destroyToast(id) {
        var el = document.getElementById(id);
        if(el) {
            el.classList.add('fade-out');
            setTimeout(() => el.remove(), 500);
        }
    }
    
    document.addEventListener("DOMContentLoaded", function() {
        setTimeout(function() {
            destroyToast('toast-success');
            destroyToast('toast-error');
            destroyToast('toast-validation');
        }, 5000);
    });
</script>
