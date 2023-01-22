const toggleFavorite = (id, type, loadData = false) => {
    axios.post(`/favorite`, { id, type }).then(() => {
        swal("تم  بنجاح", "تم التفضيل /ازالة من المفضلة", "success");
    });
    if (loadData) {
        getFavorite();
        document.querySelector(`#favorite-${id}`).remove();
    }
};
