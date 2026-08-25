import { describe, expect, it } from 'vitest';

import { cn } from '@/lib/utils/cn';

describe('cn', () => {
    it('menggabungkan class names', () => {
        expect(cn('a', 'b')).toBe('a b');
    });

    it('mengabaikan nilai falsy', () => {
        expect(cn('a', false, undefined, null, 'b')).toBe('a b');
    });

    it('mengembalikan string kosong tanpa argumen valid', () => {
        expect(cn(false, null)).toBe('');
    });
});
