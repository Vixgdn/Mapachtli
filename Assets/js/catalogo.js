// ------------------------------------------------
// BUSCADOR LIBROS
// ------------------------------------------------
document
    .getElementById('searchInput')
    .addEventListener(
        'keyup',
        function () {

            let filter =
                this.value
                    .toUpperCase()
                    .trim();

            let container =
                document.getElementById(
                    'bookGrid'
                );

            let cards =
                container.getElementsByClassName(
                    'book-card'
                );

            let hasResults =
                false;

            // Recorrer cards
            for (
                let i = 0;
                i < cards.length;
                i++
            ) {

                let titleElement =
                    cards[i].querySelector(
                        '.book-title'
                    );

                if (titleElement) {

                    let titleText =
                        titleElement.textContent
                        ||
                        titleElement.innerText;

                    // Coincide
                    if (
                        titleText
                            .toUpperCase()
                            .indexOf(filter)
                        > -1
                    ) {

                        cards[i].style.display =
                            "";

                        hasResults = true;

                    } else {

                        cards[i].style.display =
                            "none";
                    }
                }
            }

            // No resultados
            let noResultsMsg =
                document.getElementById(
                    'noResults'
                );

            if (
                !hasResults &&
                filter !== ""
            ) {

                noResultsMsg.classList.remove(
                    'hidden'
                );

            } else {

                noResultsMsg.classList.add(
                    'hidden'
                );
            }
        }
    );