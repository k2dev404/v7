(function () {
    function getCookie(name, parse = true) {
        const value = `; ${document.cookie}`;
        const parts = value.split(`; ${name}=`);
        if (parts.length === 2) {
            let value = decodeURIComponent(parts.pop().split(';').shift());

            if (parse) {
                return JSON.parse(value);
            } else {
                return value;
            }
        }

        return null;
    }

    let total = getCookie('quantity');
    if (total && total > 0) {
        document.querySelectorAll('.header-cart').forEach(function (obj) {
            obj.classList.add('active');
            obj.querySelector('span').innerText = total;
        });
    }
})();