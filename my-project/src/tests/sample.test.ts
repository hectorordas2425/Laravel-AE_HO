import { describe, it, expect } from 'jest';

describe('Sample Test Suite', () => {
    it('should return true for a simple test', () => {
        expect(true).toBe(true);
    });

    it('should perform addition correctly', () => {
        const sum = (a: number, b: number) => a + b;
        expect(sum(1, 2)).toBe(3);
    });
});