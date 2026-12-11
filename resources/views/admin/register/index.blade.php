<x-admin>
    <script src="https://unpkg.com/html5-qrcode"></script>
    <div class="admin-container">
        <div class="admin-header">
            <h2>schedule: {{ $event->title }}</h2>
        </div>

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        <div>
            <div class="scanner-controls">
                @csrf
                <label for="camera-select">Choose Camera:</label>
                <select id="camera-select">
                    <option value="">Detecting cameras...</option>
                </select>
                <button id="start-btn">Start Scanning</button>
                <button id="stop-btn" style="display:none;">Stop</button>
            </div>

            <div id="qr-reader" style="width: 100%; max-width: 500px; margin-top: 15px;"></div>
            <div id="result"></div>
        </div>

        <div class="scheduale_container">
            <h2>{{$event->title}}</h2>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>name</th>
                            <th>location</th>
                            <th>start_time</th>
                            <th>end_time</th>
                            <th>date</th>
                            <th>status</th>
                            <th>attendance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($scheduale as $block)
                        <tr>
                            <td>{{ $block->title }}</td>
                            <td>{{ $block->location }}</td>
                            <td>{{ $block->start }}</td>
                            <td>{{ $block->end }}</td>
                            <td>{{ $block->date }}</td>
                            <td>{{ $block->status }}</td>
                            <td>
                                <a href="{{ route('admin.attendance.show', $block->id) }}" class="btn btn-sm btn-warning">check</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="scheduale_container mt-5">
            <h2>Registered Attendees</h2>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Ticket ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Ticket Type</th>
                            <th>Date Registered</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($registeredAttendees as $attendee)
                        <tr>
                            <td>{{ $attendee->id }}</td>
                            <td>{{ optional($attendee->customer)->name }} {{ optional($attendee->customer)->surname }}</td>
                            <td>{{ optional($attendee->customer)->email }}</td>
                            <td>{{ optional($attendee->ticketType)->type }}</td>
                            <td>{{ $attendee->created_at->format('Y-m-d H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.attendance.tag', $attendee->id) }}" class="btn btn-sm btn-info" target="_blank">
                                    <i class="fas fa-id-badge"></i> View Tag
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">No attendees registered yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script >
    
    async function checkTicket(ticketId) {
        try {
            const url = 'http://localhost:8000/admin/attendance/check';
            const csrfToken = document.querySelector('input[name="_token"]').value;

            if (!csrfToken) {
                throw new Error('CSRF token not found.');
            }

            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    ticket_id: ticketId
                })
            });

            // Parse response
            const result = await response.json();

            if (!response.ok) {
                throw new Error(
                    result.message || `HTTP error: ${response.status}`
                );
            }

            return result;

        } catch (error) {
            console.error('Request error:', error);
            throw error;
        }
    }


    document.addEventListener("DOMContentLoaded", () => {

        const html5QrCode = new Html5Qrcode("qr-reader");

        const cameraSelect = document.getElementById("camera-select");
        const startBtn = document.getElementById("start-btn");
        const stopBtn = document.getElementById("stop-btn");
        const resultDiv = document.getElementById("result");

        const config = {
            fps: 10,
            qrbox: {
                width: 250,
                height: 250
            }
        };

        let isProcessing = false;
        let isScanning = false;

        // 1. Retrieve available cameras
        Html5Qrcode.getCameras()
            .then(cameras => {

                cameraSelect.innerHTML = "";

                if (cameras && cameras.length > 0) {

                    cameras.forEach((camera, index) => {

                        const option = document.createElement("option");

                        option.value = camera.id;
                        option.text = camera.label || `Camera ${index + 1}`;

                        const label = camera.label.toLowerCase();

                        if (
                            label.includes("back") ||
                            label.includes("environment") ||
                            label.includes("rear")
                        ) {
                            option.selected = true;
                        }

                        cameraSelect.appendChild(option);

                    });

                } else {
                    cameraSelect.innerHTML =
                        '<option value="">No cameras found</option>';
                }

            })
            .catch(error => {

                console.error("Error getting cameras:", error);

                cameraSelect.innerHTML =
                    '<option value="">Permission denied or no camera</option>';

            });


        // 2. Start QR scanner
        startBtn.addEventListener("click", async () => {

            if (isScanning) return;

            const selectedCameraId = cameraSelect.value;

            if (!selectedCameraId) {
                alert("Please select a camera first.");
                return;
            }

            try {

                await html5QrCode.start(
                    selectedCameraId,
                    config,

                    // QR successfully decoded
                    async (decodedText, decodedResult) => {

                        // Prevent multiple requests for the same detection
                        if (isProcessing) return;

                        isProcessing = true;

                        resultDiv.innerText = "Checking ticket...";

                        try {

                            const result = await checkTicket(decodedText);

                            resultDiv.innerText =
                                `Ticket: ${decodedText}\n` +
                                `Response: ${result.message}`;

                        } catch (error) {

                            resultDiv.innerText =
                                `Ticket: ${decodedText}\n` +
                                `Error: ${error.message}`;

                        } finally {

                            // Allow another scan after processing
                            isProcessing = false;

                        }

                    },

                    // QR frame decoding failures (normal during scanning)
                    (errorMessage) => {
                        // Intentionally silent
                    }
                );

                isScanning = true;

                startBtn.style.display = "none";
                stopBtn.style.display = "inline-block";

            } catch (error) {

                console.error("Failed to start camera:", error);

                alert(
                    "Could not start camera. Check camera permissions and HTTPS."
                );

            }

        });


        // 3. Stop scanner
        stopBtn.addEventListener("click", async () => {

            if (!isScanning) return;

            try {

                await html5QrCode.stop();

                isScanning = false;
                isProcessing = false;

                startBtn.style.display = "inline-block";
                stopBtn.style.display = "none";

                resultDiv.innerText = "";

            } catch (error) {

                console.error("Failed to stop scanner:", error);

            }

        });

    });

    </script>
</x-admin>