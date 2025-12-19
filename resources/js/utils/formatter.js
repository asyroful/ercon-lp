export const getUrl = import.meta.env.VITE_API_URL;

export function formatRupiah(amount) {
  if (!amount) return '';
  return 'Rp' + amount.toLocaleString('id-ID', { minimumFractionDigits: 0 });
}

export function formatSalary(salaryMin, salaryMax) {
  if (!salaryMin && !salaryMax) {
    return 'Negotiable';
  }

  if (salaryMin && !salaryMax) {
    return 'More than ' + formatRupiah(salaryMin);
  }

  if (!salaryMin && salaryMax) {
    return formatRupiah(salaryMax);
  }

  return `${formatRupiah(salaryMin)} - ${formatRupiah(salaryMax)}`;
}

export function isYoutube(url) {
  return /(youtube\.com|youtu\.be)/.test(url)
}

export function getYoutubeId(url) {
  if (!url) return null;

  if (/^[A-Za-z0-9_-]{11}$/.test(url)) {
    return url;
  }

  const match = url.match(
    /(?:v=|\/embed\/|\.be\/|\/shorts\/)([A-Za-z0-9_-]{11})/
  );

  return match ? match[1] : null;
}

export function stripHtml(html) {
  return html?.replace(/<[^>]*>/g, '') || ''
}

export function openBrochure(url) {
  if (!url) return;
  window.open(url, "_blank");
}

export function isGoogleDrive(url) {
  return /drive\.google\.com/.test(url);
}

export function getGoogleDrivePreview(url) {
  const match = url.match(/\/d\/(.*?)\//);
  if (match && match[1]) {
    const fileId = match[1];
    return `https://drive.google.com/file/d/${fileId}/preview`;
  }

  return url;
}
