<x-filament::widget>

    <x-filament::section>

        <div
            x-data="{
                time: '',
                date: '',

                updateClock() {

                    const now = new Date();

                    this.time = now.toLocaleTimeString(
                        'id-ID',
                        {
                            hour: '2-digit',
                            minute: '2-digit',
                            second: '2-digit'
                        }
                    );

                    this.date = now.toLocaleDateString(
                        'id-ID',
                        {
                            weekday: 'long',
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric'
                        }
                    );
                }
            }"

            x-init="
                updateClock();

                setInterval(() => {
                    updateClock();
                }, 1000)
            "

            class="
                text-center
                py-10
                rounded-3xl
                bg-gradient-to-r
                from-slate-800
                via-slate-900
                to-slate-800
                text-white
                shadow-2xl
            "
        >   

            <!-- JAM -->
            <div
                class="
                    text-5xl
                    font-bold
                    tracking-widest
                "
                x-text="time"
            >
            </div>

            <!-- TANGGAL -->
            <div
                class="
                    mt-4
                    text-lg
                    text-slate-300
                "
                x-text="date"
            >
            </div>

            <!-- SUBTITLE -->
            <div
                class="
                    mt-2
                    text-sm
                    text-slate-400
                "
            >
                Smart Attendance System
            </div>

        </div>

    </x-filament::section>

</x-filament::widget>