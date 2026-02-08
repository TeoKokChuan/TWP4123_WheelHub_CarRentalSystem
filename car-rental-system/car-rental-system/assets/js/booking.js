document.addEventListener('DOMContentLoaded', () => {

    // Inputs
    const rentalDate = document.getElementById('rental_date')
    const rentalTime = document.getElementById('rental_time')
    const duration   = document.getElementById('duration_days')

    // Display elements
    const totalDaysText = document.getElementById('totalDaysText') || document.getElementById('total_days')
    const rangeText     = document.getElementById('rentalRangeText') || document.getElementById('rental_result')

    // Price elements
    const rentalFeeEl   = document.getElementById('rental_fee')
    const deliveryFeeEl = document.getElementById('delivery_fee')
    const grandTotalEl  = document.getElementById('grand_total')
    const feeDaysEl     = document.getElementById('fee_days')

    // Pickup and location
    const pickupSelect = document.getElementById('pickup_type')
    const locationBox  = document.getElementById('delivery_location_box')

    // Hidden inputs
    const deliveryInput  = document.getElementById('delivery_location')
    const hiddenStart    = document.getElementById('start_datetime')
    const hiddenEnd      = document.getElementById('end_datetime')
    const totalInput     = document.getElementById('total_input')
    const pickupHidden   = document.getElementById('pickup_hidden')
    const deliveryHidden = document.getElementById('delivery_location_hidden')

    // Guard clause
    if (!rentalDate || !rentalTime || !duration) return

    // Get today's date as yyyy-mm-dd
    function getTodayStr() {
        const now = new Date()
        const yyyy = now.getFullYear()
        const mm   = String(now.getMonth() + 1).padStart(2, '0')
        const dd   = String(now.getDate()).padStart(2, '0')
        return `${yyyy}-${mm}-${dd}`
    }

    // Format date to yyyy-mm-dd hh:mm:ss
    function formatLocalDateTime(date) {
        const yyyy = date.getFullYear()
        const mm   = String(date.getMonth() + 1).padStart(2, '0')
        const dd   = String(date.getDate()).padStart(2, '0')
        const hh   = String(date.getHours()).padStart(2, '0')
        const mi   = String(date.getMinutes()).padStart(2, '0')
        const ss   = String(date.getSeconds()).padStart(2, '0')
        return `${yyyy}-${mm}-${dd} ${hh}:${mi}:${ss}`
    }

    // Set minimum rental date to today
    rentalDate.min = getTodayStr()

    // Update minimum time if today
    function updateTimeMin() {
        const todayStr = getTodayStr()
        const now = new Date()
        if (rentalDate.value === todayStr) {
            const h = String(now.getHours()).padStart(2, '0')
            const m = String(now.getMinutes()).padStart(2, '0')
            rentalTime.min = `${h}:${m}`
        } else {
            rentalTime.min = '00:00'
        }
    }

    // Calculate rental details
    function calculate() {
        const dateVal = rentalDate.value
        const timeVal = rentalTime.value
        const days    = parseInt(duration.value || 1)
        if (!dateVal || !timeVal || days < 1) return

        const start = new Date(`${dateVal}T${timeVal}`)
        const nowCheck = new Date()
        const todayStr = getTodayStr()

        // Prevent selecting past time if today
        if (dateVal === todayStr && start < nowCheck) {
            alert('You cannot select past time.')
            rentalTime.value = ''
            return
        }

        // Calculate end date
        const end = new Date(start)
        end.setDate(end.getDate() + days)

        // Update UI
        if (totalDaysText) totalDaysText.textContent = days
        if (feeDaysEl) feeDaysEl.textContent = days

        if (rangeText) {
            rangeText.textContent =
                start.toLocaleString('en-GB', { day:'2-digit', month:'short', hour:'2-digit', minute:'2-digit', hour12:true }) +
                ' – ' +
                end.toLocaleString('en-GB', { day:'2-digit', month:'short', hour:'2-digit', minute:'2-digit', hour12:true })
        }

        // Calculate fees
        let rentalFee = 0
        let deliveryFee = 0
        if (typeof PRICE_PER_DAY !== 'undefined') rentalFee = PRICE_PER_DAY * days

        // Show delivery fee if delivery selected
        if (pickupSelect && pickupSelect.value === 'delivery') {
            deliveryFee = 50
            if (locationBox) locationBox.classList.remove('d-none')
        } else {
            if (locationBox) locationBox.classList.add('d-none')
        }

        const deposit = typeof DEPOSIT !== 'undefined' ? DEPOSIT : 500
        const grandTotal = rentalFee + deliveryFee + deposit

        // Update price UI
        rentalFeeEl && (rentalFeeEl.textContent = rentalFee.toFixed(2))
        deliveryFeeEl && (deliveryFeeEl.textContent = deliveryFee.toFixed(2))
        grandTotalEl && (grandTotalEl.textContent = grandTotal.toFixed(2))

        // Update hidden inputs
        hiddenStart && (hiddenStart.value = formatLocalDateTime(start))
        hiddenEnd && (hiddenEnd.value = formatLocalDateTime(end))
        totalInput && (totalInput.value = grandTotal.toFixed(2))
        pickupHidden && pickupSelect && (pickupHidden.value = pickupSelect.value)

        if (deliveryHidden && pickupSelect?.value === 'delivery') {
            deliveryHidden.value = deliveryInput?.value.trim() || ''
        }
    }

    // Event listeners
    deliveryInput?.addEventListener('input', () => {
        if (deliveryHidden) deliveryHidden.value = deliveryInput.value.trim()
    })

    rentalDate.addEventListener('change', () => {
        updateTimeMin()
        calculate()
    })

    rentalTime.addEventListener('change', calculate)
    duration.addEventListener('input', calculate)
    pickupSelect?.addEventListener('change', calculate)

    // Initialize
    updateTimeMin()
    calculate()
})
