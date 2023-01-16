const toggleFavorite = (id, type) => {
    axios.post(`/favorite`, { id, type });
};
