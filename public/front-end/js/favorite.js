const toggleFavorite = (id, type, loadData = false) => {
    axios.post(`/favorite`, { id, type });
    if (loadData) getFavorite();
};
