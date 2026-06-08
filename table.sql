USE rd_cell;

CREATE TABLE research_projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_title VARCHAR(255) NOT NULL,
    principal_investigator VARCHAR(100) NOT NULL,
    funding_agency VARCHAR(100) NOT NULL,
    sanctioned_amount DECIMAL(12, 2) NOT NULL,
    project_status VARCHAR(50) DEFAULT 'Approved / Sanctioned'
);


CREATE TABLE project_expenses (
    expense_id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT,
    expense_head VARCHAR(100) NOT NULL, -- Equipment, Travel, Consumables
    amount_spent DECIMAL(10, 2) NOT NULL,
    remarks VARCHAR(255),
    FOREIGN KEY (project_id) REFERENCES research_projects(id) ON DELETE CASCADE
);
