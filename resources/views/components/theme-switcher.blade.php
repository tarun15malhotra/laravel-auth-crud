<!-- Theme Switcher Component -->
<div class="theme-switcher">
    <div class="dropdown">
        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
            <i class="fas fa-palette me-2"></i>Theme
        </button>
        <ul class="dropdown-menu">
            <li><h6 class="dropdown-header">Choose Theme</h6></li>
            <li>
                <button class="dropdown-item theme-option" data-gradient="default">
                    <span class="theme-preview" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);"></span>
                    Default Purple
                </button>
            </li>
            <li>
                <button class="dropdown-item theme-option" data-gradient="ocean">
                    <span class="theme-preview" style="background: linear-gradient(135deg, #667eea 0%, #22d3ee 100%);"></span>
                    Ocean Blue
                </button>
            </li>
            <li>
                <button class="dropdown-item theme-option" data-gradient="sunset">
                    <span class="theme-preview" style="background: linear-gradient(135deg, #f97316 0%, #ec4899 100%);"></span>
                    Sunset Orange
                </button>
            </li>
            <li>
                <button class="dropdown-item theme-option" data-gradient="forest">
                    <span class="theme-preview" style="background: linear-gradient(135deg, #10b981 0%, #14b8a6 100%);"></span>
                    Forest Green
                </button>
            </li>
            <li>
                <button class="dropdown-item theme-option" data-gradient="royal">
                    <span class="theme-preview" style="background: linear-gradient(135deg, #8b5cf6 0%, #3b82f6 100%);"></span>
                    Royal Blue
                </button>
            </li>
            <li>
                <button class="dropdown-item theme-option" data-gradient="fire">
                    <span class="theme-preview" style="background: linear-gradient(135deg, #ef4444 0%, #f97316 100%);"></span>
                    Fire Red
                </button>
            </li>
        </ul>
    </div>
</div>

<style>
.theme-switcher {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 1000;
}

.theme-option {
    display: flex;
    align-items: center;
    gap: 10px;
}

.theme-preview {
    display: inline-block;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    border: 2px solid #e5e7eb;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const themeOptions = document.querySelectorAll('.theme-option');
    
    themeOptions.forEach(option => {
        option.addEventListener('click', function() {
            const gradient = this.getAttribute('data-gradient');
            const gradients = {
                'default': 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                'ocean': 'linear-gradient(135deg, #667eea 0%, #22d3ee 100%)',
                'sunset': 'linear-gradient(135deg, #f97316 0%, #ec4899 100%)',
                'forest': 'linear-gradient(135deg, #10b981 0%, #14b8a6 100%)',
                'royal': 'linear-gradient(135deg, #8b5cf6 0%, #3b82f6 100%)',
                'fire': 'linear-gradient(135deg, #ef4444 0%, #f97316 100%)'
            };
            
            document.documentElement.style.setProperty('--primary-gradient', gradients[gradient]);
            localStorage.setItem('theme-gradient', gradient);
            
            // Update sidebar if exists
            const sidebarHeader = document.querySelector('.sidebar-header');
            if (sidebarHeader) {
                sidebarHeader.style.background = gradients[gradient];
            }
        });
    });
    
    // Load saved gradient
    const savedGradient = localStorage.getItem('theme-gradient');
    if (savedGradient) {
        const gradients = {
            'default': 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
            'ocean': 'linear-gradient(135deg, #667eea 0%, #22d3ee 100%)',
            'sunset': 'linear-gradient(135deg, #f97316 0%, #ec4899 100%)',
            'forest': 'linear-gradient(135deg, #10b981 0%, #14b8a6 100%)',
            'royal': 'linear-gradient(135deg, #8b5cf6 0%, #3b82f6 100%)',
            'fire': 'linear-gradient(135deg, #ef4444 0%, #f97316 100%)'
        };
        
        document.documentElement.style.setProperty('--primary-gradient', gradients[savedGradient]);
        const sidebarHeader = document.querySelector('.sidebar-header');
        if (sidebarHeader) {
            sidebarHeader.style.background = gradients[savedGradient];
        }
    }
});
</script>
