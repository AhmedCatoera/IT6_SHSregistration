import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.data('registrationWizard', () => ({
        step: 1,
        stepLabels: { 1: 'Personal', 2: 'Academic', 3: 'Guardians', 4: 'Documents', 5: 'Account' },
        lrnExists: false,
        checkLrnUrl: '',
        selectedTrack: '',
        selectedStrand: '',
        init() {
            this.checkLrnUrl = this.$el.dataset.checkLrnUrl || '';
            const params = new URLSearchParams(window.location.search);
            const s = parseInt(params.get('step') || '1', 10);
            if (s >= 1 && s <= 5) {
                this.step = s;
            }
        },
        validateStep(n) {
            const root = this.$refs['step' + n];
            if (!root) {
                return true;
            }
            const fields = root.querySelectorAll('input, select, textarea');
            for (const el of fields) {
                if (el.willValidate && !el.checkValidity()) {
                    el.reportValidity();

                    return false;
                }
            }

            return true;
        },
        next() {
            if (!this.validateStep(this.step)) {
                return;
            }
            if (this.step === 1 && this.lrnExists) {
                return;
            }
            if (this.step < 5) {
                this.step++;
            }
            this.syncUrl();
        },
        prev() {
            if (this.step > 1) {
                this.step--;
            }
            this.syncUrl();
        },
        goToStep(n) {
            if (n < this.step) {
                this.step = n;
                this.syncUrl();

                return;
            }
            if (n > this.step && this.step === 1 && this.lrnExists) {
                return;
            }
            for (let i = this.step; i < n; i++) {
                if (!this.validateStep(i)) {
                    return;
                }
            }
            this.step = n;
            this.syncUrl();
        },
        syncUrl() {
            const u = new URL(window.location.href);
            u.searchParams.set('step', this.step);
            window.history.replaceState({}, '', u);
        },
        async checkLrn(val) {
            if (!val || val.length < 3) {
                this.lrnExists = false;

                return;
            }
            try {
                const r = await fetch(`${this.checkLrnUrl}?lrn=${encodeURIComponent(val)}`, {
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                });
                const d = await r.json();
                this.lrnExists = !!d.exists;
            } catch {
                this.lrnExists = false;
            }
        },
    }));
});

Alpine.start();