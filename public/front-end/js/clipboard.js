const copyContent = async () => {
            try {
                await navigator.clipboard.writeText(location.href);
                console.log('Content copied to clipboard');
            } catch (err) {
                console.error('Failed to copy: ', err);
            }
        }