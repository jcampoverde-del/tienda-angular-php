import { ComponentFixture, TestBed } from '@angular/core/testing';
import { ProductoDetalles } from './producto-detalles';

describe('ProductoDetalles', () => {
  let component: ProductoDetalles;
  let fixture: ComponentFixture<ProductoDetalles>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [ProductoDetalles],
    }).compileComponents();

    fixture = TestBed.createComponent(ProductoDetalles);
    component = fixture.componentInstance;
    await fixture.whenStable();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
