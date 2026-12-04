export function buildWhatsappUrl(
    phoneNumber: string,
    message = '',
): string {
    const phone = phoneNumber.replace(/\D/g, '');
    const query = message ? `?text=${encodeURIComponent(message)}` : '';

    return `https://wa.me/${phone}${query}`;
}
