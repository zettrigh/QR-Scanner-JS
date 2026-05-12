export class ScannerComponent {
    constructor(containerId, resultId) {
        this.containerId = containerId;
        this.resultDiv = document.getElementById(resultId);
        this.scanner = null;
        this.isScanning = false;
    }

    init() {
        // html5-qrcode is loaded globally via CDN
        this.scanner = new Html5Qrcode(this.containerId);
    }

    async start() {
        if (!this.scanner) this.init();
        
        try {
            await this.scanner.start(
                { facingMode: "environment" },
                { fps: 10, qrbox: { width: 250, height: 250 } },
                this.onScanSuccess.bind(this)
            );
            this.isScanning = true;
        } catch (err) {
            console.error("Error al iniciar la cámara:", err);
            this.showMessage("Error al acceder a la cámara", false);
        }
    }

    async stop() {
        if (this.isScanning && this.scanner) {
            try {
                await this.scanner.stop();
                this.isScanning = false;
                this.scanner.clear();
            } catch (err) {
                console.error("Error al detener la cámara:", err);
            }
        }
    }

    async onScanSuccess(decodedText) {
        if (!this.isScanning) return;
        
        // Pausa el escaneo temporalmente
        await this.scanner.pause(true);
        this.showMessage("Procesando préstamo...", null);
        
        try {
            const response = await fetch('api/process-loan.php', {
                method: 'POST',
                body: JSON.stringify({ qr_code: decodedText }),
                headers: { 'Content-Type': 'application/json' }
            });

            const res = await response.json();
            this.showMessage(res.success ? "Préstamo registrado exitosamente" : res.message, res.success);

        } catch (err) {
            console.error("Error de red:", err);
            this.showMessage("Error de red al procesar", false);
        } finally {
            // Reanudar cámara después de unos segundos si sigue en la vista
            setTimeout(async () => {
                if (this.isScanning) {
                    this.resultDiv.classList.add('hidden');
                    await this.scanner.resume();
                }
            }, 3000);
        }
    }

    showMessage(message, isSuccess) {
        this.resultDiv.classList.remove('hidden', 'bg-red-100', 'bg-green-100', 'bg-blue-100', 'text-red-700', 'text-green-700', 'text-blue-700');
        this.resultDiv.textContent = message;
        
        if (isSuccess === true) {
            this.resultDiv.classList.add('bg-green-100', 'text-green-700');
        } else if (isSuccess === false) {
            this.resultDiv.classList.add('bg-red-100', 'text-red-700');
        } else {
            this.resultDiv.classList.add('bg-blue-100', 'text-blue-700');
        }
    }
}
