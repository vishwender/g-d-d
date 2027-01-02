window.profilePhotoUrl = function (photo, gender) {
    if (!photo || !String(photo).trim()) {
        return '/images/profile_photos/' + (String(gender || '').trim().toLowerCase() === 'female' ? 'girl.jpg' : 'boy.jpg');
    }

    const path = String(photo).trim();
    if (/^(?:https?:)?\/\//i.test(path) || path.startsWith('/')) return path;
    if (path.startsWith('members/')) return '/storage/' + path;
    if (/^(?:photos|storage|images|img|uploads)\//.test(path)) return '/' + path;
    return '/photos/photo/' + path;
};

// Show the default picture when a member photo fails to load.
document.addEventListener('error', function (event) {
    const image = event.target;
    const fallback = image instanceof HTMLImageElement && image.dataset.photoFallback;
    if (!fallback) return;
    delete image.dataset.photoFallback;
    image.src = fallback;
}, true);
