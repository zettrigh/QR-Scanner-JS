export class GeneratorComponent {
    constructor(selectId, qrContainerId) {
        this.selectEl = document.getElementById(selectId);
        this.qrContainer = document.getElementById(qrContainerId);
        this.initialized = false;
    }

    async init() {
        if (!this.initialized) {
            this.setupEventListeners();
            this.initialized = true;
        }
        await this.loadBooks();
    }

    setupEventListeners() {
        this.selectEl.addEventListener('change', (e) => {
            const token = e.target.value;
            if (token) {
                this.generateQR(token);
            } else {
                this.clearQR();
            }
        });
    }

    async loadBooks() {
        try {
            const response = await fetch('api/get-books.php');
            const res = await response.json();
            
            if (res.success && res.data) {
                this.populateSelect(res.data);
            } else {
                console.error("Error al cargar libros:", res.message);
            }
        } catch (err) {
            console.error("Error de red:", err);
        }
    }

    populateSelect(books) {
        this.selectEl.innerHTML = '<option value="">-- Selecciona un libro --</option>';
        books.forEach(book => {
            const option = document.createElement('option');
            option.value = book.qr_token;
            option.textContent = `${book.title} - ${book.author}`;
            this.selectEl.appendChild(option);
        });
    }

    generateQR(text) {
        this.clearQR();
        
        // qrcode.js loaded globally via CDN
        this.qrCodeInstance = new QRCode(this.qrContainer, {
            text: text,
            width: 256,
            height: 256,
            colorDark : "#000000",
            colorLight : "#ffffff",
            correctLevel : QRCode.CorrectLevel.H
        });
        
        // Remove the 'title' attribute that qrcode.js adds automatically
        // This prevents the QR value from showing up when hovering the mouse
        this.qrContainer.removeAttribute('title');
        setTimeout(() => {
            const qrImg = this.qrContainer.querySelector('img');
            if (qrImg) qrImg.removeAttribute('title');
        }, 50);
        
        // Add styling animation class
        this.qrContainer.classList.remove('hidden');
        this.qrContainer.classList.add('animate-fade-in');
    }

    clearQR() {
        this.qrContainer.innerHTML = '';
        this.qrContainer.classList.add('hidden');
        if (this.qrCodeInstance) {
            this.qrCodeInstance.clear();
            this.qrCodeInstance = null;
        }
    }
}
