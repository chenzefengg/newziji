export function toNumber(value: number | string | undefined | null): number {
  const result = Number(value ?? 0);
  return Number.isFinite(result) ? result : 0;
}

export function formatCurrency(value: number | string | undefined | null): string {
  return `¥${toNumber(value).toFixed(2)}`;
}
