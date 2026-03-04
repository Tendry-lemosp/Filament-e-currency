import "./bootstrap";

window.Echo.channel("exchange-rates").listen(".exchange-rate.created", (e) => {
    const deviseCode = e.deviseCode;
    const rate = parseFloat(e.rate);

    // MGA = default currency → no conversion
    if (deviseCode === "MGA") return;

    const dataDevise = document.querySelector(`[data-devise="${deviseCode}"]`);

    const balance = parseFloat(dataDevise.dataset.balance);
    // Rate update
    const rateEl = dataDevise.querySelector(".rate-value");

    // MGA balance update
    const balanceMGAEl = dataDevise.querySelector(".balance-mga");

    if (rateEl) {
        rateEl.innerText = rate.toLocaleString("fr-FR") + " Ar";
    }

    if (balanceMGAEl) {
        balanceMGAEl.innerText =
            (balance * rate).toLocaleString("fr-FR") + " Ar";
    }
});

window.Echo.channel("accounts-updated").listen(".accounts.updated", (e) => {
    const balance = parseFloat(e.balance);
    const deviseCode = e.deviseCode;
    const deviseSymbol = e.deviseSymbol;
    const rate = parseFloat(e.rate);

    // MGA = default currency → no conversion
    if (deviseCode === "MGA") return;

    const dataDevise = document.querySelector(`[data-devise="${deviseCode}"]`);

    // MGA balance update
    const balanceMGAEl = dataDevise.querySelector(".balance-mga");

    const balanceValueEl = dataDevise.querySelector(".balance-value");

    if (balanceMGAEl) {
        balanceMGAEl.innerText =
            (balance * rate).toLocaleString("fr-FR") + " Ar";
    }

    if (balanceValueEl) {
        balanceValueEl.innerText =
            balance.toLocaleString("fr-FR") + " " + deviseSymbol;
    }
});
