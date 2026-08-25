/**
 * Menggabungkan class names, mengabaikan nilai falsy.
 * Primitif sederhana tanpa dependency eksternal.
 */
export function cn(...classes: Array<string | false | null | undefined>): string {
    return classes.filter(Boolean).join(' ');
}
