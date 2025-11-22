<script>
    // ======================
    // Ambil waktu expired (ISO 8601 → 100% aman untuk JavaScript)
    // ======================

    @if ($akses && $akses->expires_at)
        let endTime = new Date("{{ \Carbon\Carbon::parse($akses->expires_at)->toIso8601String() }}").getTime();
    @else
        let endTime = 0; // supaya tidak error JS
    @endif


    function updateCountdown() {

        let now = new Date().getTime();
        let distance = endTime - now;

        // Jika waktu habis
        if (distance <= 0) {

            const timer = document.getElementById("timer");
            if (timer) {
                timer.innerHTML = "Waktu Habis";
            }

            setTimeout(() => {
                alert("Waktu akses Anda telah berakhir.");
                window.location.href = "{{ route('user.requests') }}";
            }, 300);

            return;
        }

        // Hitung jam / menit / detik
        let hours = Math.floor(distance / (1000 * 60 * 60));
        let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        let seconds = Math.floor((distance % (1000 * 60)) / 1000);

        const timer = document.getElementById("timer");
        if (timer) {
            timer.innerHTML =
                hours + " jam " + minutes + " menit " + seconds + " detik";
        }
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);

</script>
