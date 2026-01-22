function calculateBudget() {
    const venue = parseFloat(document.getElementById('venue').value) || 0;
    const catering = parseFloat(document.getElementById('catering').value) || 0;
    const decoration = parseFloat(document.getElementById('decoration').value) || 0;
    const photography = parseFloat(document.getElementById('photography').value) || 0;
    const others = parseFloat(document.getElementById('others').value) || 0;
    
    const total = venue + catering + decoration + photography + others;
    
    const currency = document.getElementById('currency').value;
    let currencySymbol = currency;
    
    switch (currency) {
        case 'USD':
            currencySymbol = 'USD';
            break;
        case 'EUR':
            currencySymbol = 'EUR';
            break;
        case 'IDR':
            currencySymbol = 'IDR';
            break;
        // Add more currencies as needed
    }
    
    document.getElementById('total').innerText = total;
    document.getElementById('currency-symbol').innerText = currencySymbol;
}