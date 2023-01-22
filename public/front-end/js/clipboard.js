const copyContent = async () => {
    try {
        await navigator.clipboard.writeText(location.href);
        swal("تم النسخ بنجاح", "تم نسخ رابط المشاركة بنجاح", "success");
        console.log("Content copied to clipboard");
    } catch (err) {
        console.error("Failed to copy: ", err);
    }
};
