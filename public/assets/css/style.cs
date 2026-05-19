* {
  padding: 0;
  margin: 0;
  box-sizing: border-box;
}

li {
  list-style: none;
}

a {
  text-decoration: none;
}

html {
  font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
}

::-webkit-scrollbar {
  width: 1px;
}

::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 10px;
}

::-webkit-scrollbar-thumb {
  background: #888;
  border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
  background: #555;
}

.contain {
  padding: 0;
  margin: 0;
  background-color: #f8fafc;
  width: 100%;
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
}
.contain-wrap {
  width: 400px;
  min-height: 300px;
  background-color: #ffffff;
  border: solid 1px #e2e8f0;
  border-radius: 20px;
  padding: 2rem;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}
.contain-wrap-logo {
  margin: auto;
  width: 100px;
  height: 100px;
}
.contain-wrap-logo-item {
  width: 100%;
  height: 100%;
  object-fit: contain;
}
.contain-wrap-form-label {
  width: 100%;
}
.contain-wrap-form-input {
  width: 100%;
  height: 35px;
  margin: 0.5rem 0;
  padding: 0 0.5rem;
}
.contain-wrap-form-btn {
  width: 100%;
  height: 35px;
  margin: 0.1rem 0;
  border: none;
  background-color: #2563eb;
  color: #ffffff;
  font-size: 1rem;
  border-radius: 4px;
}
.contain-wrap-form-p {
  text-align: center;
  margin-top: 1rem;
}
.contain-wrap-form-p-link {
  color: #2563eb;
}

.error-message {
  background: #fee2e2;
  border-left: 4px solid #ef4444;
  color: #991b1b;
  padding: 0.75rem 1rem;
  border-radius: 0.375rem;
  font-size: 0.875rem;
  margin-bottom: 0.5rem;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  animation: slideIn 0.3s ease-out;
}

.success-message {
  background: #dcfce7;
  border-left: 4px solid #22c55e;
  color: #166534;
  padding: 0.75rem 1rem;
  border-radius: 0.375rem;
  font-size: 0.875rem;
  margin-bottom: 0.5rem;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  animation: slideIn 0.3s ease-out;
}

.containRegister {
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: #f8fafc;
  width: 100%;
  height: 100vh;
}
.containRegister-left {
  flex: 1;
  padding: 0 7rem;
}
.containRegister-left-content-logo {
  width: 300px;
  height: 150px;
  object-fit: contain;
}
.containRegister-left-content-title {
  font-size: 1.9rem;
}
.containRegister-left-content-subtitle {
  margin: 1rem 0;
  font-size: 1.1rem;
}
.containRegister-left-content-feature {
  margin: 2rem 0;
}
.containRegister-left-content-feature-item {
  display: flex;
  gap: 0.9rem;
  margin-bottom: 1.1rem;
}
.containRegister-left-content-feature-item-icon {
  font-size: 2.2rem;
  color: #2563eb;
}
.containRegister-left-content-feature-item-box-p {
  font-weight: bold;
  font-size: 20px;
}
.containRegister-left-content-feature-item-box-p2 {
  font-size: 16px;
}
.containRegister-right {
  width: 45%;
  height: 100vh;
  background-color: white;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 2rem;
}
.containRegister-right-box {
  width: 100%;
}
.containRegister-right-box-title {
  text-align: center;
  margin-bottom: 1.5rem;
  font-size: 2rem;
}
.containRegister-right-box-subtitle {
  margin: 1rem 0;
  font-size: 1.1rem;
}
.containRegister-right-box-form-label {
  width: 100%;
}
.containRegister-right-box-form-input {
  width: 100%;
  height: 35px;
  margin: 0.5rem 0;
  padding: 0 0.5rem;
}
.containRegister-right-box-form-btn {
  width: 100%;
  height: 35px;
  margin: 0.1rem 0;
  border: none;
  background-color: #2563eb;
  color: #ffffff;
  font-size: 1rem;
  border-radius: 4px;
}
.containRegister-right-box-form-p {
  text-align: center;
  margin-top: 1rem;
}
.containRegister-right-box-form-p-link {
  color: #2563eb;
}

#close {
  display: none;
}
@media (max-width: 768px) {
  #close {
    display: initial;
    margin: 2rem;
    font-size: 1.5rem;
  }
}

a .active {
  background-color: #f8fafc;
  border-left: solid 5px #2563eb;
  border-right: solid 5px #2563eb;
  margin: 0 1rem;
  margin: 0 1rem;
  padding: 0.5rem 0.8rem;
}
@media (max-width: 992px) {
  a .active {
    padding: 0.5rem;
    margin: 0 0.5rem;
  }
}
@media (max-width: 768px) {
  a .active {
    margin: 0 1rem;
    padding: 0.5rem 0.8rem;
  }
}

.main-header-account-wrap.show {
  display: block;
}

.container {
  display: flex;
  background-color: #ffffff;
}
@media (max-width: 768px) {
  .container {
    position: relative;
  }
}

.aside {
  width: 19%;
  height: 100vh;
  position: fixed;
  border-right: solid 1px #e2e8f0;
}
@media (max-width: 768px) {
  .aside {
    z-index: 100;
    position: fixed;
    width: 40%;
    background-color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    height: 60px;
    padding: 1rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    overflow: visible;
  }
}
.aside-menu {
  display: none;
}
@media (max-width: 768px) {
  .aside-menu {
    display: initial;
    font-size: 1.4rem;
    padding: 0.1rem 0.8rem;
    border: solid 1px #e2e8f0;
    border-radius: 5px;
  }
}
.aside-header {
  padding: 1.3rem 2rem;
  border-bottom: solid 1px #e2e8f0;
  margin-bottom: 1rem;
}
@media (max-width: 992px) {
  .aside-header {
    padding: 1rem;
  }
}
@media (max-width: 768px) {
  .aside-header {
    padding: 0;
    margin: 0;
    border: none;
  }
}
.aside-header-info {
  margin: 0.5rem 0;
  padding: 0.6rem 0.9rem;
  border-radius: 12px;
  display: flex;
  align-items: center;
  gap: 0.25rem;
}
.aside-header-info-name {
  font-size: 1.1rem;
  font-weight: 700;
  color: #1e293b;
  letter-spacing: -0.025em;
  text-transform: capitalize;
}
.aside-header-info-role {
  display: inline-flex;
  align-self: flex-start;
  font-size: 0.7rem;
  font-weight: 600;
  color: #1e40af;
  background-color: rgba(30, 64, 175, 0.1);
  text-transform: uppercase;
  letter-spacing: 0.05em;
  padding: 0.25rem 0.75rem;
  border-radius: 9999px;
}
.aside-header-info-location {
  font-size: 0.85rem;
  color: #64748b;
  display: flex;
  align-items: center;
  gap: 0.4rem;
  text-transform: capitalize;
}
@media (max-width: 768px) {
  .aside-list {
    position: absolute;
    top: 0;
    right: -100%;
    background-color: #ffffff;
    width: 35%;
    height: 100vh;
    border-left: solid 2px #2563eb;
    transition: right 0.5s ease;
    box-shadow: -5px 0 15px rgba(0, 0, 0, 0.1);
    display: block;
    z-index: 9999;
    overflow-y: auto;
  }
  .aside-list.active-menu {
    right: 0 !important;
  }
}
.aside-list-item-link-li {
  color: #64748b;
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 0.5rem 2rem;
  transition: 0.5s;
}
@media (max-width: 992px) {
  .aside-list-item-link-li {
    padding: 0.5rem 1rem;
  }
}
@media (max-width: 768px) {
  .aside-list-item-link-li {
    padding: 0.5rem 2rem;
  }
}
.aside-list-item-link-li:hover {
  background-color: #f8fafc;
  border-left: solid 5px #2563eb;
  border-right: solid 5px #2563eb;
  margin: 0 1rem;
  padding: 0.5rem 0.8rem;
}
@media (max-width: 768px) {
  .aside-list-item-link-li:hover {
    padding: 0;
    margin: 0;
    border: none;
  }
}
.aside-list-item-link-li-icon {
  width: 40px;
  height: 40px;
  border-radius: 50%;
}
@media (max-width: 768px) {
  .aside-list-item-link-li-icon {
    width: 40px;
    height: 40px;
  }
}
.aside-list-item-link-li-span {
  text-align: left;
}
@media (max-width: 768px) {
  .aside-list-item-link-li-span {
    font-size: 11px;
  }
}

.main {
  flex: 1;
  min-height: 100vh;
  background-color: #f8fafc;
  padding: 1rem 1.2rem;
  margin-left: 19%;
}
@media (max-width: 992px) {
  .main {
    padding: 0.8rem;
  }
}
@media (max-width: 768px) {
  .main {
    margin-left: 0;
    margin-top: 60px;
  }
}
.main-header {
  width: 100%;
  height: 70px;
  background-color: #ffffff;
  border: solid 1px #e2e8f0;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1rem 1.5rem;
  font-size: 1.1rem;
  font-weight: bolder;
  position: relative;
}
@media (max-width: 992px) {
  .main-header {
    padding: 0.5rem 1rem;
  }
}
.main-header-account {
  width: 40px;
  height: 40px;
  border: solid 2px #0f172a;
  border-radius: 50%;
  background-color: red;
  display: flex;
  align-items: center;
  justify-content: center;
}
.main-card {
  margin-top: 1rem;
}
@media (max-width: 992px) {
  .main-card {
    margin-top: 0.5rem;
  }
}
.main-card-box {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 1rem;
  margin: 1rem 0;
}
@media (max-width: 992px) {
  .main-card-box {
    margin: 0.5rem 0;
    gap: 0.5rem;
    grid-template-columns: repeat(2, 1fr);
  }
}
@media (max-width: 576px) {
  .main-card-box {
    grid-template-columns: repeat(1, 1fr);
  }
}
.main-card-box-item {
  background-color: #ffffff;
  padding: 20px;
  position: relative;
  transition: 0.5s;
  border: solid 1px #e2e8f0;
  box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
}
.main-card-box-item:hover {
  transform: translateY(-0.3rem);
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}
.main-card-box-item-header {
  display: flex;
  justify-content: space-between;
}
.main-card-box-item-header-subtitle {
  font-weight: 490;
  text-transform: capitalize;
}
.main-card-box-item-header-icon {
  position: absolute;
  top: 14%;
  right: 8%;
  width: 40px;
  height: 40px;
  object-fit: contain;
}
.main-card-box-item-body {
  font-size: 2rem;
  margin: 8px 0;
}
.main-chart-box {
  margin-top: 1rem;
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 1rem;
}
@media (max-width: 992px) {
  .main-chart-box {
    margin: 0.5rem 0;
    gap: 0.5rem;
    grid-template-columns: repeat(2, 1fr);
  }
}
@media (max-width: 576px) {
  .main-chart-box {
    grid-template-columns: repeat(1, 1fr);
  }
}
.main-chart-box-item {
  background-color: #ffffff;
  padding: 20px;
  min-height: 250px;
  transition: 0.5s;
  border: solid 1px #e2e8f0;
}
.main-chart-box-item:hover {
  transform: translateY(-0.3rem);
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}
.main-chart-box-item-title {
  border-bottom: solid 1px #e2e8f0;
  padding-bottom: 10px;
}
.main-chart-box-item-body {
  padding: 20px;
  margin-top: 1rem;
  min-height: 150px;
}
.main-stat {
  margin-top: 1rem;
}
.main-stat-box {
  margin: 1rem 0;
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1rem;
}
@media (max-width: 992px) {
  .main-stat-box {
    margin: 0;
    gap: 0.5rem;
  }
}
@media (max-width: 576px) {
  .main-stat-box {
    grid-template-columns: repeat(1, 1fr);
  }
}
.main-stat-box-item1 {
  background-color: #ffffff;
  padding: 20px;
  border-left: solid 5px #ef4444;
  transition: 0.5s;
  box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
}
@media (max-width: 992px) {
  .main-stat-box-item1 {
    margin: 0.5rem 0;
  }
}
.main-stat-box-item1:hover {
  transform: translateY(-0.3rem);
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}
.main-stat-box-item1-title {
  padding-bottom: 10px;
  border-bottom: solid 1px #e2e8f0;
  text-transform: capitalize;
}
.main-stat-box-item1-body {
  margin-top: 10px;
}
.main-stat-box-item1-body-list {
  display: flex;
  gap: 10px;
  margin: 10px 5px;
  justify-content: space-between;
  padding: 0.5rem;
  background-color: #f8fafc;
  font-weight: 550;
}
.main-stat-box-item1-body-list-span {
  font-weight: lighter;
}
.main-stat-box-item2 {
  background-color: #ffffff;
  padding: 20px;
  border-left: solid 5px #f59e0b;
  transition: 0.5s;
  box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
}
@media (max-width: 992px) {
  .main-stat-box-item2 {
    margin: 0.5rem 0;
  }
}
.main-stat-box-item2:hover {
  transform: translateY(-0.3rem);
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}
.main-stat-box-item2-title {
  padding-bottom: 10px;
  border-bottom: solid 1px #e2e8f0;
  text-transform: capitalize;
}
.main-stat-box-item2-body {
  margin-top: 10px;
}
.main-stat-box-item2-body-list {
  display: flex;
  gap: 10px;
  margin: 10px 5px;
  justify-content: space-between;
  padding: 0.5rem;
  background-color: #f8fafc;
  font-weight: 550;
}
.main-stat-box-item2-body-list-span {
  font-weight: lighter;
}

.close-add-btn {
  position: absolute;
  top: 1.5rem;
  right: 2.5rem;
  font-size: 3rem;
  cursor: pointer;
}

.add-product-container.active {
  right: 0;
}

.add-product-container {
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(255, 255, 255, 0.9);
  width: 100%;
  height: 100%;
  z-index: 10000;
  position: fixed;
  top: 0;
  right: -100%;
  transition: right 0.4s ease-in-out;
}
.add-product-container-form {
  background-color: white;
  border: solid 1px #e2e8f0;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  padding: 2rem;
  margin: 2rem;
  width: 40rem;
  border-radius: 0.5rem;
}
.add-product-container-form-title {
  text-transform: uppercase;
  font-size: 1.6rem;
  text-align: center;
}
.add-product-container-form-label {
  display: block;
  font-size: 1rem;
  padding-top: 0.5rem;
}
.add-product-container-form-select {
  width: 100%;
  height: 40px;
}
.add-product-container-form-input {
  margin: 0.4rem 0;
  border: solid 1px black;
  border-radius: 0.5rem;
  padding: 0.5rem;
  text-transform: none;
  width: 100%;
}
.add-product-container-form-btn {
  cursor: pointer;
  display: inline-block;
  padding: 0.9rem 0.5rem;
  border-radius: 0.5rem;
  color: white;
  background-color: #10b981;
  font-size: 1rem;
  border: none;
  text-align: center;
  width: 100%;
  margin: 1.5rem 0;
}

.produit-body {
  background-color: #ffffff;
  width: 100%;
  height: auto;
  height: auto;
  padding: 2rem;
  border: solid 1px #e2e8f0;
  margin-top: 1rem;
  position: relative;
}
@media (max-width: 992px) {
  .produit-body {
    padding: 1rem;
  }
}
.produit-body-head {
  display: flex;
  justify-content: space-between;
  border-bottom: solid 1px #e2e8f0;
  padding-bottom: 1rem;
}
.produit-body-head-p {
  font-size: 1.2rem;
  font-weight: bold;
}
.produit-body-head-btn {
  background-color: #2563eb;
  color: #ffffff;
  border: none;
  padding: 0.7rem;
  border-radius: 10px;
}
.produit-body-search {
  display: flex;
  gap: 15px;
  border-radius: 8px;
  flex-wrap: wrap;
  margin: 1rem 0;
  background-color: transparent;
}
.produit-body-search-input {
  padding: 0.7rem;
  width: 60%;
  outline: none;
  border-radius: 8px;
  border: solid 1px #e2e8f0;
  outline: none;
  background-color: transparent;
}
@media (max-width: 992px) {
  .produit-body-search-input {
    width: 50%;
  }
}
.produit-body-search-select {
  width: 25%;
  padding: 0.7rem;
  border-radius: 8px;
  border: solid 1px #e2e8f0;
  background-color: transparent;
}
@media (max-width: 992px) {
  .produit-body-search-select {
    width: 25%;
  }
}
.produit-body-search-btn {
  display: flex;
  gap: 5px;
}
.produit-body-search-btn1 {
  height: 40px;
  width: 150px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: 0.5s;
  display: flex;
  align-items: center;
  justify-content: center;
}
.produit-body-search-btn1:hover {
  background-color: transparent;
  color: #0f172a;
  font-weight: bold;
  border: solid 2px #0f172a;
}
.produit-body-search-btn2 {
  height: 40px !important;
  width: 150px !important;
  border: solid 2px #0f172a;
  border-radius: 8px;
  cursor: pointer;
  transition: 0.5s;
}
.produit-body-search-btn2:hover {
  background-color: #0f172a;
  color: #ffffff;
  font-weight: bold;
  border: solid 2px #0f172a;
}
.produit-body-list {
  margin-top: 0.5rem;
}
.produit-body-list-box {
  width: 100%;
  height: auto;
}
@media (max-width: 576px) {
  .produit-body-list-box {
    overflow-x: auto;
  }
}
.produit-body-list-box-table {
  width: 100%;
  border: solid 1px #e2e8f0;
  border-collapse: collapse;
}
.produit-body-list-box-table-th {
  padding: 1rem;
  background-color: #64748b;
  color: #ffffff;
  text-align: left;
}
.produit-body-list-box-table-td {
  text-align: left;
  padding: 10px 20px;
  border-bottom: solid 1px #e2e8f0;
}
.produit-body-list-box-table-tdQuantity {
  text-align: center;
  padding: 10px 20px;
  border-bottom: solid 1px #e2e8f0;
}

#btn {
  display: flex;
  align-items: center;
  justify-content: left;
  gap: 5px;
}

#view {
  width: 40px;
  height: 40px;
  background-color: #64748b;
  border-radius: 5px;
  display: flex;
  align-items: center;
  justify-content: center;
}

#update {
  width: 40px;
  height: 40px;
  background-color: #f59e0b;
  border-radius: 5px;
  display: flex;
  align-items: center;
  justify-content: center;
}

#delete {
  width: 40px;
  height: 40px;
  background-color: #ef4444;
  border: none;
  border-radius: 5px;
  display: flex;
  align-items: center;
  justify-content: center;
}

tr:hover {
  background-color: #f1f1f1;
}

.textarea {
  height: 220px;
}

.update-categories {
  width: 100%;
  height: 100%;
}
.update-categories-form {
  padding: 1rem;
}
.update-categories-form-label {
  display: block;
  font-size: 1rem;
  padding-top: 0.5rem;
}
.update-categories-form-input {
  margin: 0.4rem 0;
  border: solid 1px black;
  border-radius: 0.5rem;
  padding: 0.5rem 1rem;
  text-transform: none;
  width: 100%;
  height: 40px;
  background-color: transparent;
}
.update-categories-form-textarea {
  margin: 0.4rem 0;
  border: solid 1px black;
  border-radius: 0.5rem;
  padding: 0.5rem 1rem;
  text-transform: none;
  width: 100%;
  height: 80px;
  background-color: transparent;
}
.update-categories-form-btn {
  cursor: pointer;
  display: inline-block;
  padding: 0.9rem 0.5rem;
  border-radius: 0.5rem;
  color: white;
  background-color: #10b981;
  font-size: 1rem;
  border: none;
  text-align: center;
  width: 100%;
  margin: 1.5rem 0;
}

.sectionCommande {
  padding: 4rem 8rem;
}
.sectionCommande-form-card-info {
  text-align: right;
}
.sectionCommande-form-client {
  margin-top: 1rem;
}
.sectionCommande-form-client-grid {
  margin-top: 0.5rem;
}
.sectionCommande-form-client-grid-field input {
  border-bottom: solid 1px black;
  border-top: none;
  border-left: none;
  border-right: none;
}
.sectionCommande-form-produits {
  width: 100%;
  margin-top: 1.2rem;
}
.sectionCommande-form-produits-box {
  width: 100%;
}
.sectionCommande-form-produits-box-table {
  border-collapse: collapse;
}
.sectionCommande-form-produits-box-table-thead {
  width: 100%;
  background-color: violet;
}
.sectionCommande-form-produits-box-table-thead-tr {
  width: 100%;
}
.sectionCommande-form-produits-box-table-thead-tr-th {
  width: 500px;
  padding: 0.5rem 2rem;
}
.sectionCommande-form-produits-box-table-tbody {
  text-align: center;
}
.sectionCommande-form-produits-box-table-tbody-tr-td-select {
  padding: 0.4rem;
}
.sectionCommande-form-produits-box-table-tbody-tr-td-btn {
  background-color: red;
  padding: 0.5rem;
  border: none;
  margin: 0.5rem;
}
.produit-body-filter {
  display: flex;
  gap: 15px;
  width: 100%;
  flex-wrap: wrap;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
  padding: 1rem;
  border-radius: 8px;
}
.produit-body-filter-group {
  flex: 1;
  min-width: 200px;
}
.produit-body-filter-group-select {
  width: 100%;
  padding: 10px;
  border-radius: 8px;
  margin-top: 0.5rem;
  border: solid 1px #e2e8f0;
  background-color: transparent;
}
.produit-body-filter-group-input {
  width: 100%;
  padding: 10px;
  border-radius: 8px;
  margin-top: 0.5rem;
  border: solid 1px #e2e8f0;
  background-color: transparent;
  outline: none;
}
.produit-body-item {
  margin-top: 1rem;
  border: solid 1px #e2e8f0;
  padding: 1rem;
  border-radius: 10px;
  background-color: rgba(235, 238, 243, 0.4);
}
.produit-body-item-date {
  color: #64748b;
}
.produit-body-item-header {
  display: flex;
  margin: 1rem 0;
  justify-content: space-between;
}
.produit-body-item-header-title {
  font-weight: bold;
}
.produit-body-item-header-subtitle {
  color: #64748b;
}
.produit-body-item-header-badge {
  background-color: #10b981;
  padding: 0.5rem;
  border-radius: 5px;
  text-transform: uppercase;
}
.produit-body-item-content {
  display: flex;
  justify-content: space-between;
  background-color: #f8fafc;
  padding: 0.5rem 0.8rem;
  border-radius: 10px;
}
.produit-body-item-content-info {
  display: flex;
  flex-direction: column;
}
.produit-body-item-content-info-label {
  color: #64748b;
}
.produit-body-item-content-info-value {
  font-weight: bold;
  margin-top: 5px;
}
.produit-body-item-user {
  margin-top: 1rem;
  color: #64748b;
}

/*# sourceMappingURL=style.cs.map */
