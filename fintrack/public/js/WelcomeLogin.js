document.addEventListener("DOMContentLoaded", function () {
    // Particle background
    const canvas = document.getElementById("particle-canvas");
    if (canvas) {
        const ctx = canvas.getContext("2d");
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
        let particles = [],
            count = 100,
            maxDist = 120;
        const mouse = { x: null, y: null, radius: 250 };

        window.addEventListener("mousemove", (e) => {
            mouse.x = e.x;
            mouse.y = e.y;
        });
        window.addEventListener("mouseout", () => {
            mouse.x = undefined;
            mouse.y = undefined;
        });
        window.addEventListener("resize", () => {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
            init();
        });

        class Particle {
            constructor(x, y, dx, dy, size) {
                this.x = x;
                this.y = y;
                this.directionX = dx;
                this.directionY = dy;
                this.size = size;
            }
            draw() {
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2, false);
                ctx.fillStyle = "rgba(241,196,15,0.5)";
                ctx.fill();
            }
            update() {
                if (this.x > canvas.width || this.x < 0)
                    this.directionX = -this.directionX;
                if (this.y > canvas.height || this.y < 0)
                    this.directionY = -this.directionY;
                this.x += this.directionX;
                this.y += this.directionY;
                this.draw();
            }
        }

        function init() {
            particles = [];
            for (let i = 0; i < count; i++) {
                let size = Math.random() * 2 + 1;
                let x = Math.random() * canvas.width;
                let y = Math.random() * canvas.height;
                let dx = Math.random() * 1.6 - 0.8;
                let dy = Math.random() * 1.6 - 0.8;
                particles.push(new Particle(x, y, dx, dy, size));
            }
        }
        function connect() {
            for (let a = 0; a < particles.length; a++) {
                for (let b = a; b < particles.length; b++) {
                    let dist = Math.hypot(
                        particles[a].x - particles[b].x,
                        particles[a].y - particles[b].y
                    );
                    if (dist < maxDist) {
                        ctx.strokeStyle =
                            "rgba(241,196,15," +
                            (1 - dist / maxDist) * 0.3 +
                            ")";
                        ctx.lineWidth = 1;
                        ctx.beginPath();
                        ctx.moveTo(particles[a].x, particles[a].y);
                        ctx.lineTo(particles[b].x, particles[b].y);
                        ctx.stroke();
                    }
                }
                if (mouse.x !== undefined) {
                    let distMouse = Math.hypot(
                        particles[a].x - mouse.x,
                        particles[a].y - mouse.y
                    );
                    if (distMouse < mouse.radius) {
                        ctx.strokeStyle =
                            "rgba(241,196,15," +
                            (1 - distMouse / mouse.radius) * 0.5 +
                            ")";
                        ctx.lineWidth = 1;
                        ctx.beginPath();
                        ctx.moveTo(mouse.x, mouse.y);
                        ctx.lineTo(particles[a].x, particles[a].y);
                        ctx.stroke();
                    }
                }
            }
        }
        function animate() {
            requestAnimationFrame(animate);
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            for (let p of particles) p.update();
            connect();
        }
        init();
        animate();
    }

    // Auto-hide alert
    document.querySelectorAll(".alert").forEach((a) =>
        setTimeout(() => {
            a.style.display = "none";
        }, 3000)
    );
});
