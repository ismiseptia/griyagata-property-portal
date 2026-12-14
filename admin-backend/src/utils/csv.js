export const generateCsv = (rows, columns) => {
  const header = columns.join(',');
  const csvRows = rows.map((row) =>
    columns
      .map((column) => {
        const value = row[column] == null ? '' : String(row[column]).replace(/"/g, '""');
        return `"${value}"`;
      })
      .join(',')
  );
  return [header, ...csvRows].join('\r\n');
};
