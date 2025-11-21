// Next-Level Dynamic Features

// Particle System
class ParticleSystem {
    constructor() {
        this.particles = [];
        this.canvas = document.createElement('canvas');
        this.ctx = this.canvas.getContext('2d');
        this.init();
    }

    init() {
        this.canvas.style.position = 'fixed';
        this.canvas.style.top = '0';
        this.canvas.style.left = '0';
        this.canvas.style.width = '100%';
        this.canvas.style.height = '100%';
        this.canvas.style.pointerEvents = 'none';
        this.canvas.style.zIndex = '-1';
        document.body.appendChild(this.canvas);

        this.resize();
        this.createParticles();
        this.animate();

        window.addEventListener('resize', () => this.resize());
    }

    resize() {
        this.canvas.width = window.innerWidth;
        this.canvas.height = window.innerHeight;
    }

    createParticles() {
        for (let i = 0; i < 100; i++) {
            this.particles.push({
                x: Math.random() * this.canvas.width,
                y: Math.random() * this.canvas.height,
                vx: (Math.random() - 0.5) * 0.5,
                vy: (Math.random() - 0.5) * 0.5,
                size: Math.random() * 2 + 1,
                opacity: Math.random() * 0.5 + 0.2
            });
        }
    }

    animate() {
        this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);

        this.particles.forEach(particle => {
            particle.x += particle.vx;
            particle.y += particle.vy;

            if (particle.x < 0 || particle.x > this.canvas.width) particle.vx *= -1;
            if (particle.y < 0 || particle.y > this.canvas.height) particle.vy *= -1;

            this.ctx.beginPath();
            this.ctx.arc(particle.x, particle.y, particle.size, 0, Math.PI * 2);
            this.ctx.fillStyle = `rgba(0, 212, 255, ${particle.opacity})`;
            this.ctx.fill();
        });

        requestAnimationFrame(() => this.animate());
    }
}

// Advanced Counter Animation
function animateCounter(element, target, duration = 2000) {
    const start = 0;
    const startTime = performance.now();
    
    function update(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        
        // Easing function
        const easeOutCubic = 1 - Math.pow(1 - progress, 3);
        const current = start + (target - start) * easeOutCubic;
        
        if (element.id === 'attendance-counter' || element.id === 'overall-attendance') {
            element.textContent = Math.floor(current) + '%';
        } else if (element.id === 'credits-counter' || element.id === 'pending-counter' || 
                   element.id === 'submitted-counter' || element.id === 'overdue-counter' ||
                   element.id === 'classes-attended' || element.id === 'classes-missed' || 
                   element.id === 'total-classes') {
            element.textContent = Math.floor(current);
        } else {
            element.textContent = current.toFixed(1);
        }
        
        if (progress < 1) {
            requestAnimationFrame(update);
        }
    }
    
    requestAnimationFrame(update);
}

// Typing Effect
function typeWriter(element, text, speed = 100) {
    let i = 0;
    element.textContent = '';
    
    function type() {
        if (i < text.length) {
            element.textContent += text.charAt(i);
            i++;
            setTimeout(type, speed);
        }
    }
    
    type();
}

// 3D Card Tilt Effect
function init3DTilt() {
    const cards = document.querySelectorAll('.card, .stats-card');
    
    cards.forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const rotateX = (y - centerY) / 10;
            const rotateY = (centerX - x) / 10;
            
            card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(20px)`;
        });
        
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) translateZ(0px)';
        });
    });
}

// Glitch Text Effect
function glitchText(element) {
    const originalText = element.textContent;
    const glitchChars = '!@#$%^&*()_+-=[]{}|;:,.<>?';
    let iterations = 0;
    
    const interval = setInterval(() => {
        element.textContent = originalText
            .split('')
            .map((char, index) => {
                if (index < iterations) {
                    return originalText[index];
                }
                return glitchChars[Math.floor(Math.random() * glitchChars.length)];
            })
            .join('');
        
        if (iterations >= originalText.length) {
            clearInterval(interval);
        }
        
        iterations += 1 / 3;
    }, 30);
}

// Neon Glow Effect
function addNeonGlow(element) {
    element.style.textShadow = `
        0 0 5px #00d4ff,
        0 0 10px #00d4ff,
        0 0 15px #00d4ff,
        0 0 20px #00d4ff,
        0 0 35px #00d4ff,
        0 0 40px #00d4ff
    `;
    element.style.animation = 'neonFlicker 2s infinite alternate';
}

// Matrix Rain Effect
function createMatrixRain() {
    const canvas = document.createElement('canvas');
    const ctx = canvas.getContext('2d');
    
    canvas.style.position = 'fixed';
    canvas.style.top = '0';
    canvas.style.left = '0';
    canvas.style.width = '100%';
    canvas.style.height = '100%';
    canvas.style.pointerEvents = 'none';
    canvas.style.zIndex = '-2';
    canvas.style.opacity = '0.1';
    
    document.body.appendChild(canvas);
    
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
    
    const matrix = "ABCDEFGHIJKLMNOPQRSTUVWXYZ123456789@#$%^&*()*&^%+-/~{[|`]}";
    const matrixArray = matrix.split("");
    
    const fontSize = 10;
    const columns = canvas.width / fontSize;
    
    const drops = [];
    for (let x = 0; x < columns; x++) {
        drops[x] = 1;
    }
    
    function draw() {
        ctx.fillStyle = 'rgba(0, 0, 0, 0.04)';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        
        ctx.fillStyle = '#00d4ff';
        ctx.font = fontSize + 'px monospace';
        
        for (let i = 0; i < drops.length; i++) {
            const text = matrixArray[Math.floor(Math.random() * matrixArray.length)];
            ctx.fillText(text, i * fontSize, drops[i] * fontSize);
            
            if (drops[i] * fontSize > canvas.height && Math.random() > 0.975) {
                drops[i] = 0;
            }
            drops[i]++;
        }
    }
    
    setInterval(draw, 35);
}

// Smooth Page Transitions
function initPageTransitions() {
    const links = document.querySelectorAll('a[href^="?page="]');
    
    links.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            
            // Fade out effect
            document.body.style.opacity = '0';
            document.body.style.transform = 'scale(0.95)';
            
            setTimeout(() => {
                window.location.href = link.href;
            }, 300);
        });
    });
}

// Dynamic Background
function createDynamicBackground() {
    const colors = [
        'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
        'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
        'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
        'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)'
    ];
    
    let currentIndex = 0;
    
    setInterval(() => {
        currentIndex = (currentIndex + 1) % colors.length;
        document.body.style.background = colors[currentIndex];
    }, 10000);
}

// Real-time Clock with Effects
function initEnhancedClock() {
    const clockElement = document.createElement('div');
    clockElement.id = 'enhanced-clock';
    clockElement.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        color: white;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 1.2rem;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px);
        padding: 10px 20px;
        border-radius: 25px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        z-index: 1000;
    `;
    
    document.body.appendChild(clockElement);
    
    function updateClock() {
        const now = new Date();
        const time = now.toLocaleTimeString();
        const date = now.toLocaleDateString();
        
        clockElement.innerHTML = `
            <div style="text-align: center;">
                <div style="font-size: 0.9rem; opacity: 0.8;">${date}</div>
                <div class="neon-text">${time}</div>
            </div>
        `;
    }
    
    updateClock();
    setInterval(updateClock, 1000);
}

// Initialize all enhanced features
document.addEventListener('DOMContentLoaded', function() {
    // Initialize particle system
    new ParticleSystem();
    
    // Initialize 3D tilt effects
    init3DTilt();
    
    // Animate counters
    setTimeout(() => {
        const cgpaCounter = document.getElementById('cgpa-counter');
        const attendanceCounter = document.getElementById('attendance-counter');
        const creditsCounter = document.getElementById('credits-counter');
        const pendingCounter = document.getElementById('pending-counter');
        const submittedCounter = document.getElementById('submitted-counter');
        const overdueCounter = document.getElementById('overdue-counter');
        const avgGradeCounter = document.getElementById('avg-grade-counter');
        
        if (cgpaCounter) animateCounter(cgpaCounter, 8.7);
        if (attendanceCounter) animateCounter(attendanceCounter, 92);
        if (creditsCounter) animateCounter(creditsCounter, 22);
        if (pendingCounter) animateCounter(pendingCounter, 1);
        if (submittedCounter) animateCounter(submittedCounter, 4);
        if (overdueCounter) animateCounter(overdueCounter, 1);
        if (avgGradeCounter) animateCounter(avgGradeCounter, 7.8);
        
        // Attendance counters
        const overallAttendance = document.getElementById('overall-attendance');
        const classesAttended = document.getElementById('classes-attended');
        const classesMissed = document.getElementById('classes-missed');
        const totalClasses = document.getElementById('total-classes');
        
        if (overallAttendance) animateCounter(overallAttendance, 83);
        if (classesAttended) animateCounter(classesAttended, 275);
        if (classesMissed) animateCounter(classesMissed, 55);
        if (totalClasses) animateCounter(totalClasses, 330);
    }, 500);
    
    // Initialize enhanced clock
    initEnhancedClock();
    
    // Initialize page transitions
    initPageTransitions();
    
    // Create matrix rain effect (optional)
    // createMatrixRain();
    
    // Add glitch effect to main title
    const mainTitle = document.querySelector('h1.holographic');
    if (mainTitle) {
        mainTitle.addEventListener('click', () => glitchText(mainTitle));
    }
    
    // Add professional styling to important elements
    document.querySelectorAll('.professional-text').forEach(element => {
        element.style.color = '#4f46e5';
        element.style.fontWeight = '600';
    });
    
    // Smooth scroll reveal
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe all cards for reveal animation
    document.querySelectorAll('.card, .stats-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(50px)';
        card.style.transition = 'all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
        observer.observe(card);
    });
});

// Add CSS for enhanced effects
const enhancedStyles = `
    <style>
        @keyframes neonFlicker {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }
        
        .holographic {
            background: linear-gradient(45deg, #4f46e5, #06b6d4, #10b981, #4f46e5);
            background-size: 400% 400%;
            animation: holographicShift 3s ease infinite;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            cursor: pointer;
        }
        
        @keyframes holographicShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        
        body {
            transition: all 0.3s ease;
        }
    </style>
`;

document.head.insertAdjacentHTML('beforeend', enhancedStyles);